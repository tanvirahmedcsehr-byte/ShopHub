@extends('layouts.account')
@section('title', 'My Orders')
@section('account')
<h1 class="text-2xl font-bold">My Orders</h1>
<div class="mt-6 space-y-3">
    @forelse($orders as $order)
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm flex flex-wrap justify-between gap-3">
            <div>
                <p class="font-semibold">Order #{{ $order->id }}</p>
                <p class="text-sm text-slate-500">{{ $order->created_at->format('M d, Y H:i') }} · {{ $order->items_count }} items</p>
            </div>
            <div class="text-right space-y-1">
                <p class="font-semibold">৳{{ number_format($order->total, 2) }}</p>
                <p class="text-sm capitalize text-slate-600">{{ $order->status }} / {{ $order->payment_status }}</p>
                <div class="flex gap-3 justify-end text-sm">
                    <a href="{{ route('account.orders.show', $order) }}" class="text-[#16A34A]">Details</a>
                    <a href="{{ route('account.orders.track', $order) }}" class="text-slate-600">Track</a>
                </div>
            </div>
        </div>
    @empty
        <p class="text-slate-600">No orders yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $orders->links() }}</div>
@endsection
