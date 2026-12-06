@extends('layouts.admin')
@section('title', 'Payments')
@section('heading', 'Payment Management')
@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-2" @change="$el.requestSubmit()">
    <select name="status" class="rounded-lg border-slate-300 text-sm">
        <option value="">All statuses</option>
        @foreach(['pending','verified','rejected'] as $status)
            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
        @endforeach
    </select>
    <select name="method" class="rounded-lg border-slate-300 text-sm">
        <option value="">All methods</option>
        @foreach(['bank_transfer','bkash','nagad'] as $method)
            <option value="{{ $method }}" @selected(request('method') === $method)>{{ str_replace('_',' ', $method) }}</option>
        @endforeach
    </select>
</form>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Order</th>
                <th class="px-4 py-2">Customer</th>
                <th class="px-4 py-2">Method</th>
                <th class="px-4 py-2">Reference</th>
                <th class="px-4 py-2">Status</th>
                <th class="px-4 py-2">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($payments as $payment)
                <tr class="border-t align-top">
                    <td class="px-4 py-2"><a href="{{ route('admin.orders.show', $payment->order) }}" class="text-emerald-700">#{{ $payment->order_id }}</a><div class="text-xs text-slate-500">৳{{ number_format($payment->order->total, 2) }}</div></td>
                    <td class="px-4 py-2">{{ $payment->order->user->name }}<div class="text-xs text-slate-500">{{ $payment->order->user->email }}</div></td>
                    <td class="px-4 py-2 capitalize">{{ str_replace('_',' ', $payment->method) }}</td>
                    <td class="px-4 py-2">{{ $payment->reference }}</td>
                    <td class="px-4 py-2 capitalize">{{ $payment->status }}</td>
                    <td class="px-4 py-2">
                        @if($payment->status === 'pending')
                            <form method="POST" action="{{ route('admin.payments.verify', $payment) }}" class="inline">@csrf
                                <input type="hidden" name="notes" value="Verified from payments module">
                                <button class="text-emerald-700">Verify</button>
                            </form>
                            <form method="POST" action="{{ route('admin.payments.reject', $payment) }}" class="inline ml-2">@csrf
                                <input type="hidden" name="notes" value="Rejected from payments module">
                                <button class="text-red-600">Reject</button>
                            </form>
                        @else
                            <span class="text-slate-400">{{ $payment->notes ?: '—' }}</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-6 text-slate-500">No payment submissions.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $payments->links() }}</div>
@endsection
