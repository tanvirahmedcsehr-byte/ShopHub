@extends('layouts.store')

@section('title', 'Checkout')

@section('content')
@php
    $methodLabels = collect($methods)->mapWithKeys(fn ($method, $key) => [$key => $method['label']])->all();
    $methodsNeedingRef = collect($methods)->filter(fn ($method) => $method['requires_reference'])->keys()->values()->all();
@endphp

<div
    class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="{
        paymentMethod: '{{ old('payment_method', 'cod') }}',
        labels: {{ Js::from($methodLabels) }},
        needingRef: {{ Js::from($methodsNeedingRef) }},
        get needsReference() {
            return this.needingRef.includes(this.paymentMethod);
        },
        get payLabel() {
            if (this.paymentMethod === 'cod') {
                return 'Place Order';
            }

            return 'Pay with ' + (this.labels[this.paymentMethod] || 'selected method');
        }
    }"
>
    <h1 class="text-3xl font-bold text-gray-900">Checkout</h1>
    <p class="mt-2 text-sm text-slate-500">Enter shipping details, choose a payment method, then confirm payment.</p>

    <form method="POST" action="{{ route('checkout.store') }}" class="mt-8 grid lg:grid-cols-5 gap-8" id="checkout-form">
        @csrf

        <div class="lg:col-span-3 space-y-6">
            <div class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Shipping details</h2>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Full name</label>
                    <input name="shipping_name" value="{{ old('shipping_name', auth()->user()->name) }}" placeholder="Full name" class="mt-1 w-full rounded-lg border-gray-200" required>
                    @error('shipping_name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Phone</label>
                    <input name="shipping_phone" value="{{ old('shipping_phone') }}" placeholder="01XXXXXXXXX" class="mt-1 w-full rounded-lg border-gray-200" required>
                    @error('shipping_phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Address</label>
                    <input name="shipping_address" value="{{ old('shipping_address') }}" placeholder="House, road, area" class="mt-1 w-full rounded-lg border-gray-200" required>
                    @error('shipping_address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">City</label>
                        <input name="shipping_city" value="{{ old('shipping_city') }}" placeholder="Dhaka" class="mt-1 w-full rounded-lg border-gray-200" required>
                        @error('shipping_city')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Postal code</label>
                        <input name="shipping_postal_code" value="{{ old('shipping_postal_code') }}" placeholder="1200" class="mt-1 w-full rounded-lg border-gray-200" required>
                        @error('shipping_postal_code')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <div class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Payment method</h2>
                <div class="space-y-2">
                    @foreach($methods as $key => $method)
                        <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-gray-200 px-3 py-3 hover:border-[#16A34A]" :class="paymentMethod === '{{ $key }}' ? 'border-[#16A34A] bg-[#F0FDF4]' : ''">
                            <input
                                type="radio"
                                name="payment_method"
                                value="{{ $key }}"
                                class="text-[#16A34A] focus:ring-[#16A34A]"
                                x-model="paymentMethod"
                                @checked(old('payment_method', 'cod') === $key)
                                required
                            >
                            <span class="font-medium text-gray-900">{{ $method['label'] }}</span>
                        </label>
                    @endforeach
                </div>
                @error('payment_method')<p class="text-sm text-red-600">{{ $message }}</p>@enderror

                <div x-show="needsReference" x-cloak class="rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <label class="text-sm font-semibold text-amber-900">Transaction ID / Reference</label>
                    <input
                        name="payment_reference"
                        value="{{ old('payment_reference') }}"
                        placeholder="e.g. TXN123456 or bank slip note"
                        class="mt-2 w-full rounded-lg border-amber-200"
                        :required="needsReference"
                    >
                    <p class="mt-2 text-xs text-amber-800">For bank transfer / bKash / Nagad, enter the transaction ID so admin can verify payment.</p>
                    @error('payment_reference')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
                </div>

                <button
                    type="submit"
                    class="flex w-full items-center justify-center rounded-full bg-[#16A34A] px-6 py-3.5 text-sm font-semibold text-white hover:bg-[#15803D] lg:hidden"
                    x-text="payLabel"
                >
                    Place Order
                </button>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="sticky top-24 space-y-4 rounded-2xl border border-gray-200 bg-[#F8FAFC] p-5 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Order summary</h2>
                <div class="space-y-3">
                    @foreach($cart->items as $item)
                        <div class="flex justify-between gap-3 text-sm">
                            <span class="text-slate-700">{{ $item->product->name }} × {{ $item->quantity }}</span>
                            <span class="shrink-0 font-medium">৳{{ number_format($item->lineTotal(), 2) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-2 border-t border-gray-200 pt-3 text-sm">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Subtotal</span>
                        <span>৳{{ number_format($cart->subtotal(), 2) }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-slate-500">Shipping</span>
                        <span>৳{{ number_format($shippingFee, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-lg font-semibold text-gray-900">
                        <span>Total</span>
                        <span>৳{{ number_format($cart->subtotal() + $shippingFee, 2) }}</span>
                    </div>
                </div>

                <div class="rounded-xl border border-emerald-200 bg-white p-3 text-sm text-slate-600">
                    <p class="font-medium text-gray-900">Payment</p>
                    <p class="mt-1" x-text="labels[paymentMethod] || 'Select a payment method'"></p>
                </div>

                <button
                    type="submit"
                    class="flex w-full items-center justify-center rounded-full bg-[#16A34A] px-6 py-3.5 text-sm font-semibold text-white shadow-sm hover:bg-[#15803D]"
                    x-text="payLabel"
                >
                    Place Order
                </button>
                <p class="text-center text-xs text-slate-500">Fill shipping details and choose payment, then press the button to confirm.</p>
            </div>
        </div>
    </form>
</div>
@endsection
