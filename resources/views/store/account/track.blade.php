@extends('layouts.account')
@section('title', 'Track Order #'.$order->id)
@section('account')
@php
    $steps = ['pending', 'confirmed', 'shipped', 'delivered'];
    $current = $order->status === 'cancelled' ? -1 : array_search($order->status, $steps, true);
@endphp
<h1 class="text-2xl font-bold">Track Order #{{ $order->id }}</h1>
<p class="mt-2 text-sm text-slate-600">Placed {{ $order->created_at->format('M d, Y H:i') }} · Payment: <span class="capitalize">{{ $order->payment_status }}</span></p>

@if($order->status === 'cancelled')
    <div class="mt-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-red-800 text-sm">This order was cancelled.</div>
@else
    <div class="mt-8 grid sm:grid-cols-4 gap-4">
        @foreach($steps as $i => $step)
            <div class="rounded-2xl border p-4 {{ $i <= $current ? 'border-[#16A34A] bg-[#F0FDF4]' : 'border-gray-200 bg-white' }}">
                <p class="text-xs uppercase tracking-wide {{ $i <= $current ? 'text-[#16A34A]' : 'text-slate-400' }}">Step {{ $i + 1 }}</p>
                <p class="mt-1 font-semibold capitalize {{ $i <= $current ? 'text-gray-900' : 'text-slate-400' }}">{{ $step }}</p>
            </div>
        @endforeach
    </div>
@endif

<div class="mt-8 rounded-2xl border border-gray-200 bg-white p-5">
    <h2 class="font-semibold mb-3">Order items</h2>
    @foreach($order->items as $item)
        <div class="flex justify-between py-2 border-b last:border-0 text-sm">
            <span>{{ $item->name }} × {{ $item->quantity }}</span>
            <span>৳{{ number_format($item->lineTotal(), 2) }}</span>
        </div>
    @endforeach
    <p class="mt-4 text-sm text-slate-600">{{ $order->shipping_name }} · {{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
</div>
@endsection
