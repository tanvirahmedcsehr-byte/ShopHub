<?php

namespace App\Services;

use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Models\Product;
use App\Models\User;
use App\Services\Payments\PaymentManager;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CheckoutService
{
    public function __construct(
        private CartService $cartService,
        private PaymentManager $paymentManager,
    ) {}

    /**
     * @param  array{
     *     shipping_name: string,
     *     shipping_phone: string,
     *     shipping_address: string,
     *     shipping_city: string,
     *     shipping_postal_code: string,
     *     payment_method: string,
     *     payment_reference?: string|null
     * }  $data
     */
    public function placeOrder(User $user, array $data): Order
    {
        $cart = $this->cartService->getCart()->load(['items.product']);

        if ($cart->items->isEmpty()) {
            throw new InvalidArgumentException('Your cart is empty.');
        }

        $method = $data['payment_method'];
        $this->paymentManager->assertValidMethod($method);

        if ($this->paymentManager->requiresReference($method) && empty($data['payment_reference'])) {
            throw new InvalidArgumentException('Payment reference / transaction ID is required.');
        }

        return DB::transaction(function () use ($user, $cart, $data, $method) {
            $subtotal = 0.0;

            foreach ($cart->items as $item) {
                /** @var Product $product */
                $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->firstOrFail();

                if (! $product->is_active) {
                    throw new InvalidArgumentException("{$product->name} is no longer available.");
                }

                if ($product->stock < 1) {
                    throw new InvalidArgumentException("{$product->name} is out of stock and cannot be purchased.");
                }

                if ($product->stock < $item->quantity) {
                    throw new InvalidArgumentException("Only {$product->stock} left for {$product->name}.");
                }

                $subtotal += (float) $product->price * $item->quantity;
            }

            $shippingFee = (float) config('shophub.shipping_fee', 50);
            $total = $subtotal + $shippingFee;

            $order = Order::create([
                'user_id' => $user->id,
                'status' => 'pending',
                'payment_method' => $method,
                'payment_status' => 'pending',
                'subtotal' => $subtotal,
                'shipping_fee' => $shippingFee,
                'total' => $total,
                'shipping_name' => $data['shipping_name'],
                'shipping_phone' => $data['shipping_phone'],
                'shipping_address' => $data['shipping_address'],
                'shipping_city' => $data['shipping_city'],
                'shipping_postal_code' => $data['shipping_postal_code'],
            ]);

            foreach ($cart->items as $item) {
                $product = Product::query()->whereKey($item->product_id)->lockForUpdate()->firstOrFail();
                $product->decrement('stock', $item->quantity);

                $order->items()->create([
                    'product_id' => $product->id,
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item->quantity,
                ]);
            }

            if ($this->paymentManager->requiresReference($method)) {
                PaymentSubmission::create([
                    'order_id' => $order->id,
                    'method' => $method,
                    'reference' => $data['payment_reference'],
                    'status' => 'pending',
                ]);
            }

            $this->cartService->clear($cart);

            return $order->load(['items', 'paymentSubmission']);
        });
    }
}
