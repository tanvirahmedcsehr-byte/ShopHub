<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\PaymentSubmission;
use App\Models\Product;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'orders' => Order::count(),
            'pending_orders' => Order::where('status', 'pending')->count(),
            'delivered_orders' => Order::where('status', 'delivered')->count(),
            'products' => Product::count(),
            'in_stock' => Product::query()->inStock()->count(),
            'low_stock' => Product::query()->lowStock()->count(),
            'out_of_stock' => Product::query()->outOfStock()->count(),
            'customers' => User::where('role', 'customer')->count(),
            'revenue' => Order::where('payment_status', 'paid')->sum('total'),
            'pending_payments' => PaymentSubmission::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recentOrders'));
    }
}
