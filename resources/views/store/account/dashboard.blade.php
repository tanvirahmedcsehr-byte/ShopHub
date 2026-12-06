@extends('layouts.account')
@section('title', 'My Account')
@section('account')
<h1 class="text-2xl font-bold">Dashboard Overview</h1>
<div class="mt-6 grid sm:grid-cols-2 xl:grid-cols-4 gap-4">
    @foreach([['Total Orders',$stats['total_orders']],['In Progress',$stats['pending_orders']],['Delivered',$stats['delivered_orders']],['Spent (paid)','৳'.number_format($stats['total_spent'],0)]] as [$label,$value])
        <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
            <p class="text-xs uppercase tracking-wide text-slate-500">{{ $label }}</p>
            <p class="mt-2 text-2xl font-semibold">{{ $value }}</p>
        </div>
    @endforeach
</div>
<div class="mt-8 rounded-2xl border border-gray-200 bg-white shadow-sm">
    <div class="border-b px-4 py-3 font-semibold">Recent orders</div>
    <div class="divide-y">
        @forelse($orders as $order)
            <a href="{{ route('account.orders.show', $order) }}" class="flex items-center justify-between px-4 py-3 text-sm hover:bg-slate-50">
                <span>#{{ $order->id }} · {{ $order->created_at->format('M d, Y') }}</span>
                <span class="capitalize">{{ $order->status }} · ৳{{ number_format($order->total, 0) }}</span>
            </a>
        @empty
            <p class="px-4 py-6 text-slate-500 text-sm">No orders yet.</p>
        @endforelse
    </div>
</div>
@endsection
