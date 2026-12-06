<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class OrderService
{
    /** @var array<string, list<string>> */
    private array $transitions = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipped', 'cancelled'],
        'shipped' => ['delivered'],
        'delivered' => [],
        'cancelled' => [],
    ];

    public function updateStatus(Order $order, string $status): Order
    {
        if (! in_array($status, Order::STATUSES, true)) {
            throw new InvalidArgumentException('Invalid order status.');
        }

        return DB::transaction(function () use ($order, $status) {
            $order = Order::query()->whereKey($order->id)->lockForUpdate()->firstOrFail();
            $previous = $order->status;

            if ($status === $previous) {
                return $order->load(['items', 'paymentSubmission', 'user']);
            }

            $allowed = $this->transitions[$previous] ?? [];
            if (! in_array($status, $allowed, true)) {
                throw new InvalidArgumentException("Cannot change status from {$previous} to {$status}.");
            }

            if ($status === 'cancelled' && ! $order->stock_restored) {
                foreach ($order->items as $item) {
                    if ($item->product_id) {
                        Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                    }
                }
                $order->stock_restored = true;
            }

            if ($status === 'delivered' && $order->payment_method === 'cod') {
                $order->payment_status = 'paid';
            }

            $order->status = $status;
            $order->save();

            return $order->fresh(['items', 'paymentSubmission', 'user']);
        });
    }

    public function verifyPayment(Order $order, ?string $notes = null): Order
    {
        $submission = $order->paymentSubmission;

        if (! $submission) {
            throw new InvalidArgumentException('No payment submission found for this order.');
        }

        $submission->update([
            'status' => 'verified',
            'notes' => $notes,
        ]);
        $order->update(['payment_status' => 'paid']);

        if ($order->status === 'pending') {
            $order->update(['status' => 'confirmed']);
        }

        return $order->fresh(['items', 'paymentSubmission', 'user']);
    }

    public function rejectPayment(Order $order, ?string $notes = null): Order
    {
        $submission = $order->paymentSubmission;

        if (! $submission) {
            throw new InvalidArgumentException('No payment submission found for this order.');
        }

        $submission->update([
            'status' => 'rejected',
            'notes' => $notes,
        ]);
        $order->update(['payment_status' => 'failed']);

        return $order->fresh(['items', 'paymentSubmission', 'user']);
    }
}
