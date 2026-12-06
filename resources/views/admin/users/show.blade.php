@extends('layouts.admin')
@section('title', $user->name)
@section('heading', 'Customer Details')
@section('content')
<div class="rounded-xl bg-white p-5 shadow-sm mb-6">
    <p class="text-lg font-semibold">{{ $user->name }}</p>
    <p class="text-sm text-slate-600">{{ $user->email }}</p>
    <p class="text-sm text-slate-500 mt-2">Joined {{ $user->created_at->format('M d, Y') }} · {{ $user->orders_count }} orders</p>
</div>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <div class="px-4 py-3 border-b font-semibold">Order history</div>
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left"><tr><th class="px-4 py-2">Order</th><th class="px-4 py-2">Total</th><th class="px-4 py-2">Status</th><th class="px-4 py-2">Payment</th><th class="px-4 py-2"></th></tr></thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-t">
                    <td class="px-4 py-2">#{{ $order->id }}</td>
                    <td class="px-4 py-2">৳{{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-2 capitalize">{{ $order->status }}</td>
                    <td class="px-4 py-2 capitalize">{{ $order->payment_status }}</td>
                    <td class="px-4 py-2 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-emerald-700">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
