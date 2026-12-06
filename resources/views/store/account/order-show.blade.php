@extends('layouts.account')
@section('title', 'Order #'.$order->id)
@section('account')
<a href="{{ route('account.orders') }}" class="text-sm text-[#16A34A]">← Back to orders</a>
<div class="mt-3 flex flex-wrap items-center justify-between gap-3">
    <h1 class="text-2xl font-bold">Order #{{ $order->id }}</h1>
    <a href="{{ route('account.orders.track', $order) }}" class="rounded-full border border-[#16A34A] px-4 py-1.5 text-sm font-medium text-[#16A34A]">Track order</a>
</div>
<p class="mt-2 text-sm text-slate-600 capitalize">Status: {{ $order->status }} · Payment: {{ $order->payment_status }} ({{ str_replace('_', ' ', $order->payment_method) }})</p>

<div class="mt-8 grid md:grid-cols-2 gap-6">
    <div class="rounded-2xl border border-gray-200 bg-white p-5 space-y-2">
        <h2 class="font-semibold">Shipping</h2>
        <p>{{ $order->shipping_name }}</p>
        <p>{{ $order->shipping_phone }}</p>
        <p>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
    </div>
    <div class="rounded-2xl border border-gray-200 bg-white p-5 space-y-2">
        <h2 class="font-semibold">Totals</h2>
        <p class="flex justify-between text-sm"><span>Subtotal</span><span>৳{{ number_format($order->subtotal, 2) }}</span></p>
        <p class="flex justify-between text-sm"><span>Shipping</span><span>৳{{ number_format($order->shipping_fee, 2) }}</span></p>
        <p class="flex justify-between font-semibold"><span>Total</span><span>৳{{ number_format($order->total, 2) }}</span></p>
        @if($order->paymentSubmission)
            <p class="text-sm text-slate-600 mt-3">Payment ref: {{ $order->paymentSubmission->reference }} ({{ $order->paymentSubmission->status }})</p>
        @endif
    </div>
</div>
<div class="mt-6 rounded-2xl border border-gray-200 bg-white p-5">
    <h2 class="font-semibold mb-3">Items</h2>
    @foreach($order->items as $item)
        <div class="flex justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
            <span>{{ $item->name }} × {{ $item->quantity }}</span>
            <span>৳{{ number_format($item->lineTotal(), 2) }}</span>
        </div>
    @endforeach
</div>
@endsection
