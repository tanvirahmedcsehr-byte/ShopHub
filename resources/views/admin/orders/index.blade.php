@extends('layouts.admin')
@section('title', 'Orders')
@section('heading', 'Orders')
@section('content')
<form
    method="GET"
    class="mb-4 flex flex-wrap gap-2"
    x-data="{ timer: null }"
    @change="if ($event.target.matches('select')) $el.requestSubmit()"
>
    <select name="status" class="rounded-lg border-slate-300 text-sm">
        <option value="">All statuses</option>
        @foreach(['pending','confirmed','shipped','delivered','cancelled'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <select name="payment_status" class="rounded-lg border-slate-300 text-sm">
        <option value="">All payments</option>
        @foreach(['pending','paid','failed'] as $status)
            <option value="{{ $status }}" @selected(request('payment_status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <select name="payment_method" class="rounded-lg border-slate-300 text-sm">
        <option value="">All methods</option>
        @foreach(['cod','bank_transfer','bkash','nagad'] as $method)
            <option value="{{ $method }}" @selected(request('payment_method') === $method)>{{ str_replace('_',' ', $method) }}</option>
        @endforeach
    </select>
    <input
        type="search"
        name="q"
        value="{{ request('q') }}"
        placeholder="Search order/customer"
        class="rounded-lg border-slate-300 text-sm"
        @input="clearTimeout(timer); timer = setTimeout(() => $el.requestSubmit(), 450)"
        @search="$el.requestSubmit()"
    >
</form>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Order</th>
                <th class="px-4 py-2">Customer</th>
                <th class="px-4 py-2">Total</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Payment</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
                <tr class="border-t">
                    <td class="px-4 py-2">#{{ $order->id }}</td>
                    <td class="px-4 py-2">{{ $order->user->name }}</td>
                    <td class="px-4 py-2">৳{{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-2 capitalize">{{ $order->status }}</td>
                    <td class="px-4 py-2 capitalize">{{ $order->payment_status }} ({{ str_replace('_',' ', $order->payment_method) }})</td>
                    <td class="px-4 py-2 text-right"><a href="{{ route('admin.orders.show', $order) }}" class="text-emerald-700">Manage</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
