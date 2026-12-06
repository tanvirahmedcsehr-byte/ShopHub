@extends('layouts.store')
@section('title', 'Order Confirmed')
@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
    <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-full bg-[#F0FDF4] text-[#16A34A]">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
    </div>
    <h1 class="text-3xl font-bold">Order placed successfully</h1>
    <p class="mt-2 text-slate-600">Thank you! Your order <span class="font-semibold text-gray-900">#{{ $order->id }}</span> has been received.</p>

    <div class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 text-left space-y-3">
        <p class="flex justify-between text-sm"><span class="text-slate-500">Payment method</span><span class="capitalize">{{ str_replace('_', ' ', $order->payment_method) }}</span></p>
        <p class="flex justify-between text-sm"><span class="text-slate-500">Payment status</span><span class="capitalize">{{ $order->payment_status }}</span></p>
        <p class="flex justify-between text-sm"><span class="text-slate-500">Order status</span><span class="capitalize">{{ $order->status }}</span></p>
        <p class="flex justify-between text-sm"><span class="text-slate-500">Total</span><span class="font-semibold">৳{{ number_format($order->total, 2) }}</span></p>
        <div class="border-t pt-3 text-sm text-slate-600">
            <p class="font-medium text-gray-900">Ship to</p>
            <p>{{ $order->shipping_name }} · {{ $order->shipping_phone }}</p>
            <p>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
        </div>
        <ul class="border-t pt-3 space-y-1 text-sm">
            @foreach($order->items as $item)
                <li class="flex justify-between"><span>{{ $item->name }} × {{ $item->quantity }}</span><span>৳{{ number_format($item->lineTotal(), 2) }}</span></li>
            @endforeach
        </ul>
    </div>

    <div class="mt-8 flex flex-wrap justify-center gap-3">
        <a href="{{ route('shop.index') }}" class="rounded-full border border-gray-200 px-5 py-2.5 text-sm font-medium">Continue Shopping</a>
        <a href="{{ route('account.orders.show', $order) }}" class="rounded-full bg-[#16A34A] px-5 py-2.5 text-sm font-semibold text-white">View Order</a>
        <a href="{{ route('account.orders.track', $order) }}" class="rounded-full border border-[#16A34A] px-5 py-2.5 text-sm font-semibold text-[#16A34A]">Track Order</a>
    </div>
</div>
@endsection
