<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $orders = $user->orders()->latest()->take(5)->get();
        $stats = [
            'total_orders' => $user->orders()->count(),
            'pending_orders' => $user->orders()->whereIn('status', ['pending', 'confirmed', 'shipped'])->count(),
            'delivered_orders' => $user->orders()->where('status', 'delivered')->count(),
            'total_spent' => $user->orders()->where('payment_status', 'paid')->sum('total'),
        ];

        return view('store.account.dashboard', compact('orders', 'stats'));
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('store.account.orders', compact('orders'));
    }

    public function showOrder(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'paymentSubmission']);

        return view('store.account.order-show', compact('order'));
    }

    public function track(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load(['items.product', 'paymentSubmission']);

        return view('store.account.track', compact('order'));
    }

    public function payments(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('paymentSubmission')
            ->latest()
            ->paginate(10);

        return view('store.account.payments', compact('orders'));
    }

    public function settings(): View
    {
        return view('store.account.settings');
    }
}
