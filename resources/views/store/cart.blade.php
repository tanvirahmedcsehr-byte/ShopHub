@extends('layouts.store')
@section('title', 'Cart')
@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <h1 class="text-3xl font-bold">Your cart</h1>
    @if($cart->items->isEmpty())
        <p class="mt-6 text-slate-600">Cart is empty. <a href="{{ route('shop.index') }}" class="text-[#16A34A] font-medium">Continue shopping</a></p>
    @else
        <div class="mt-8 space-y-4">
            @foreach($cart->items as $item)
                <div class="flex flex-col sm:flex-row gap-4 rounded-2xl border border-gray-200 bg-white p-4">
                    <img src="{{ $item->product->imageUrl() }}" alt="" class="h-24 w-24 rounded-xl object-cover">
                    <div class="flex-1">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="font-medium">{{ $item->product->name }}</a>
                        <p class="text-sm text-slate-500">Unit: ৳{{ number_format($item->product->price, 2) }}</p>
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="mt-3 flex items-center gap-2">
                            @csrf @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="0" max="{{ $item->product->stock }}" class="w-20 rounded-lg border-gray-200 text-sm">
                            <button class="text-sm text-[#16A34A] font-medium">Update</button>
                        </form>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold">৳{{ number_format($item->lineTotal(), 2) }}</p>
                        <form method="POST" action="{{ route('cart.destroy', $item) }}" class="mt-2">@csrf @method('DELETE')<button class="text-sm text-red-600">Remove</button></form>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-8 rounded-2xl bg-[#F8FAFC] p-5 space-y-2">
            <div class="flex justify-between text-sm"><span>Subtotal</span><span>৳{{ number_format($cart->subtotal(), 2) }}</span></div>
            <div class="flex justify-between text-sm"><span>Shipping</span><span>৳{{ number_format($shippingFee, 2) }}</span></div>
            <div class="flex justify-between text-lg font-semibold border-t border-gray-200 pt-2"><span>Total</span><span>৳{{ number_format($cart->subtotal() + $shippingFee, 2) }}</span></div>
            <div class="pt-4 flex flex-wrap gap-3">
                <a href="{{ route('shop.index') }}" class="rounded-full border border-gray-200 px-5 py-2.5 text-sm font-medium">Continue Shopping</a>
                <a href="{{ route('checkout.create') }}" class="rounded-full bg-[#16A34A] px-6 py-2.5 text-sm font-semibold text-white hover:bg-[#15803D]">Proceed to Checkout</a>
            </div>
        </div>
    @endif
</div>
@endsection
