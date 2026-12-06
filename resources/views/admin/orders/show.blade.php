@extends('layouts.admin')
@section('title', 'Order #'.$order->id)
@section('heading', 'Order #'.$order->id)
@section('content')
<div class="grid lg:grid-cols-2 gap-6">
    <div class="rounded-xl bg-white p-5 shadow-sm space-y-2">
        <p><span class="text-slate-500">Customer:</span> {{ $order->user->name }} ({{ $order->user->email }})</p>
        <p><span class="text-slate-500">Payment:</span> {{ str_replace('_',' ', $order->payment_method) }} / {{ $order->payment_status }}</p>
        <p><span class="text-slate-500">Status:</span> <span class="capitalize">{{ $order->status }}</span></p>
        <p class="pt-2">{{ $order->shipping_name }} · {{ $order->shipping_phone }}</p>
        <p>{{ $order->shipping_address }}, {{ $order->shipping_city }} {{ $order->shipping_postal_code }}</p>
        @if($order->paymentSubmission)
            <div class="mt-4 rounded-lg bg-slate-50 p-3 text-sm">
                <p class="font-medium">Payment submission</p>
                <p>Ref: {{ $order->paymentSubmission->reference }}</p>
                <p>Status: {{ $order->paymentSubmission->status }}</p>
                @if($order->paymentSubmission->status === 'pending')
                    <div class="mt-3 flex gap-2">
                        <form method="POST" action="{{ route('admin.orders.verify-payment', $order) }}">@csrf<button class="rounded bg-emerald-700 text-white px-3 py-1.5">Verify</button></form>
                        <form method="POST" action="{{ route('admin.orders.reject-payment', $order) }}">@csrf<button class="rounded bg-red-600 text-white px-3 py-1.5">Reject</button></form>
                    </div>
                @endif
            </div>
        @endif
        <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 flex gap-2 items-end">
            @csrf
            @method('PATCH')
            <div class="flex-1">
                <label class="text-sm font-medium">Update status</label>
                <select name="status" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    @foreach(\App\Models\Order::STATUSES as $status)
                        <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
            </div>
            <button class="rounded-lg bg-slate-900 text-white px-4 py-2 text-sm">Save</button>
        </form>
    </div>
    <div class="rounded-xl bg-white p-5 shadow-sm">
        <h2 class="font-semibold mb-3">Items</h2>
        @foreach($order->items as $item)
            <div class="flex justify-between py-2 border-b text-sm">
                <span>{{ $item->name }} × {{ $item->quantity }}</span>
                <span>৳{{ number_format($item->lineTotal(), 2) }}</span>
            </div>
        @endforeach
        <div class="mt-3 space-y-1 text-sm">
            <p class="flex justify-between"><span>Subtotal</span><span>৳{{ number_format($order->subtotal, 2) }}</span></p>
            <p class="flex justify-between"><span>Shipping</span><span>৳{{ number_format($order->shipping_fee, 2) }}</span></p>
            <p class="flex justify-between font-semibold"><span>Total</span><span>৳{{ number_format($order->total, 2) }}</span></p>
        </div>
    </div>
</div>
@endsection
