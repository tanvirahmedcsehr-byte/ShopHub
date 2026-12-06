@extends('layouts.admin')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach([
        'Revenue (paid)' => '৳'.number_format($stats['revenue'], 2),
        'Total Orders' => $stats['orders'],
        'Pending Orders' => $stats['pending_orders'],
        'Delivered Orders' => $stats['delivered_orders'],
        'Total Products' => $stats['products'],
        'In Stock Products' => $stats['in_stock'],
        'Low Stock Products' => $stats['low_stock'],
        'Out of Stock Products' => $stats['out_of_stock'],
        'Customers' => $stats['customers'],
        'Pending Payments' => $stats['pending_payments'],
    ] as $label => $value)
        <div class="rounded-xl bg-white p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold">{{ $value }}</p>
        </div>
    @endforeach
</div>
<div class="mt-8 rounded-xl bg-white shadow-sm overflow-hidden">
    <div class="px-4 py-3 border-b font-semibold">Recent orders</div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left"><tr><th class="px-4 py-2">ID</th><th class="px-4 py-2">Customer</th><th class="px-4 py-2">Total</th><th class="px-4 py-2">Status</th><th class="px-4 py-2"></th></tr></thead>
        <tbody>
            @foreach($recentOrders as $order)
                <tr class="border-t">
                    <td class="px-4 py-2">#{{ $order->id }}</td>
                    <td class="px-4 py-2">{{ $order->user->name }}</td>
                    <td class="px-4 py-2">৳{{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-2 capitalize">{{ $order->status }}</td>
                    <td class="px-4 py-2 text-right"><a class="text-emerald-700" href="{{ route('admin.orders.show', $order) }}">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
