@extends('layouts.account')
@section('title', 'Payment Information')
@section('account')
<h1 class="text-2xl font-bold">Payment Information</h1>
<p class="mt-2 text-sm text-slate-500">Payment methods used on your orders. Mock gateways (bKash/Nagad/Bank) require admin verification.</p>
<div class="mt-6 overflow-x-auto rounded-2xl border border-gray-200 bg-white shadow-sm">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-3">Order</th>
                <th class="px-4 py-3">Method</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Reference</th>
                <th class="px-4 py-3">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr class="border-t">
                    <td class="px-4 py-3"><a class="text-[#16A34A]" href="{{ route('account.orders.show', $order) }}">#{{ $order->id }}</a></td>
                    <td class="px-4 py-3 capitalize">{{ str_replace('_',' ', $order->payment_method) }}</td>
                    <td class="px-4 py-3 capitalize">{{ $order->payment_status }}</td>
                    <td class="px-4 py-3">{{ $order->paymentSubmission?->reference ?? '—' }}</td>
                    <td class="px-4 py-3">৳{{ number_format($order->total, 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-slate-500">No payment records yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
