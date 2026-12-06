@extends('layouts.store')
@section('title', $product->name)
@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <nav class="text-sm text-slate-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-[#16A34A]">Home</a> /
        <a href="{{ route('shop.index') }}" class="hover:text-[#16A34A]">Shop</a> /
        <a href="{{ route('categories.show', $product->category->slug) }}" class="hover:text-[#16A34A]">{{ $product->category->name }}</a> /
        <span class="text-gray-900">{{ $product->name }}</span>
    </nav>

    <div class="grid lg:grid-cols-2 gap-10">
        <div class="space-y-3" x-data="{ active: '{{ $product->imageUrl() }}' }">
            <div class="aspect-square overflow-hidden rounded-3xl border border-gray-200 bg-[#F8FAFC]">
                <img :src="active" alt="{{ $product->name }}" class="h-full w-full object-cover">
            </div>
            <div class="flex gap-3">
                @foreach([$product->imageUrl(), $product->imageUrl().'&sat=-20', $product->imageUrl().'&bri=5'] as $i => $thumb)
                    <button type="button" @click="active = '{{ $thumb }}'" class="h-20 w-20 overflow-hidden rounded-xl border border-gray-200">
                        <img src="{{ $product->imageUrl() }}" alt="" class="h-full w-full object-cover {{ $i > 0 ? 'opacity-80' : '' }}">
                    </button>
                @endforeach
            </div>
        </div>

        <div>
            <p class="text-sm uppercase tracking-wide text-slate-500">{{ $product->category->name }}</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-bold text-gray-900">{{ $product->name }}</h1>
            <div class="mt-3 flex items-center gap-2 text-sm">
                <span class="text-amber-500">★ {{ $product->reviews_avg_rating ? number_format($product->reviews_avg_rating, 1) : '—' }}</span>
                <span class="text-slate-400">({{ $product->reviews_count }} reviews)</span>
            </div>
            <div class="mt-4 flex items-end gap-3">
                <p class="text-3xl font-bold text-[#16A34A]">৳{{ number_format($product->price, 0) }}</p>
                @if($product->hasDiscount())
                    <p class="text-lg text-slate-400 line-through">৳{{ number_format($product->compare_price, 0) }}</p>
                    <span class="rounded-md bg-red-500 px-2 py-0.5 text-xs font-semibold text-white">-{{ $product->discountPercent() }}%</span>
                @endif
            </div>
            @if($product->isOutOfStock())
                <p class="mt-3 inline-flex rounded-md bg-red-600 px-2.5 py-1 text-sm font-semibold text-white">Out of Stock</p>
            @elseif($product->isLowStock())
                <p class="mt-3 inline-flex rounded-md bg-amber-500 px-2.5 py-1 text-sm font-semibold text-white">Only {{ $product->stock }} left</p>
            @else
                <p class="mt-3 text-sm font-medium text-emerald-700">In Stock</p>
            @endif
            <p class="mt-6 text-slate-700 leading-relaxed">{{ $product->description }}</p>

            <form method="POST" action="{{ route('cart.store', $product->slug) }}" class="mt-8 flex flex-wrap items-end gap-3">
                @csrf
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Qty</label>
                    <input type="number" name="quantity" value="1" min="1" max="{{ max($product->stock, 1) }}" @disabled($product->isOutOfStock()) class="mt-1 w-24 rounded-lg border-gray-200 disabled:bg-slate-100">
                </div>
                <button @disabled($product->isOutOfStock()) class="rounded-full bg-[#16A34A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#15803D] disabled:cursor-not-allowed disabled:bg-slate-300">{{ $product->isOutOfStock() ? 'Out of Stock' : 'Add to Cart' }}</button>
                <button type="button" class="rounded-full border border-gray-200 px-5 py-3 text-sm font-medium text-slate-600" title="Wishlist coming soon">Wishlist</button>
            </form>
        </div>
    </div>

    <section class="mt-16">
        <h2 class="text-2xl font-bold">Customer Reviews</h2>
        <div class="mt-6 grid lg:grid-cols-2 gap-8">
            <div class="space-y-4">
                @forelse($product->approvedReviews as $review)
                    <div class="rounded-2xl border border-gray-200 bg-white p-4">
                        <p class="font-medium">{{ $review->user->name }} · {{ $review->rating }}/5</p>
                        <p class="mt-2 text-sm text-slate-700">{{ $review->comment }}</p>
                    </div>
                @empty
                    <p class="text-slate-600">No reviews yet.</p>
                @endforelse
            </div>
            <div>
                @auth
                    <form method="POST" action="{{ route('reviews.store', $product->slug) }}" class="rounded-2xl border border-gray-200 bg-white p-5 space-y-3">
                        @csrf
                        <h3 class="font-semibold">Write a review</h3>
                        <select name="rating" class="w-full rounded-lg border-gray-200" required>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}">{{ $i }} stars</option>
                            @endfor
                        </select>
                        <textarea name="comment" rows="4" class="w-full rounded-lg border-gray-200" required placeholder="Share your experience"></textarea>
                        <button class="rounded-full bg-[#16A34A] px-5 py-2 text-sm font-semibold text-white">Submit review</button>
                    </form>
                @else
                    <p class="text-sm text-slate-600"><a href="{{ route('login') }}" class="text-[#16A34A] font-medium">Login</a> to leave a review.</p>
                @endauth
            </div>
        </div>
    </section>

    @if($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-2xl font-bold mb-6">Related products</h2>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach($related as $item)
                    <x-store.product-card :product="$item" />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
