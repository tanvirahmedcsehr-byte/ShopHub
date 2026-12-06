@php
    $badges = ['-20%', 'Hot', 'New', '-15%', 'Hot', 'New'];
    $badge = $badges[$product->id % count($badges)];
    $badgeClass = str_starts_with($badge, '-') ? 'bg-red-500' : ($badge === 'Hot' ? 'bg-orange-500' : 'bg-brand');
    $compare = round((float) $product->price * 1.22);
    $rating = $product->reviews_avg_rating ? round($product->reviews_avg_rating, 1) : 4.8;
    $reviewsCount = $product->reviews_count ?? 0;
@endphp

<div class="group flex h-full flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="relative aspect-square overflow-hidden bg-[var(--surface)]">
        <span class="absolute left-3 top-3 z-10 rounded-md {{ $badgeClass }} px-2 py-0.5 text-[11px] font-semibold text-white">{{ $badge }}</span>
        <a href="{{ route('products.show', $product->slug) }}">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        </a>
    </div>
    <div class="flex flex-1 flex-col p-3.5">
        <a href="{{ route('products.show', $product->slug) }}" class="line-clamp-2 text-sm font-semibold text-gray-900 hover:text-brand">{{ $product->name }}</a>
        <div class="mt-1.5 flex items-center gap-1 text-xs text-amber-500">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            <span class="font-medium text-gray-700">{{ number_format($rating, 1) }}</span>
            <span class="text-gray-400">({{ $reviewsCount > 0 ? $reviewsCount : '1.2k' }} reviews)</span>
        </div>
        <div class="mt-2 flex items-baseline gap-2">
            <span class="text-base font-bold text-brand">৳{{ number_format($product->price, 0) }}</span>
            <span class="text-xs text-gray-400 line-through">৳{{ number_format($compare, 0) }}</span>
        </div>
        <div class="mt-auto flex items-center gap-2 pt-3">
            <form method="POST" action="{{ route('cart.store', $product->slug) }}" class="flex-1">
                @csrf
                <input type="hidden" name="quantity" value="1">
                <button type="submit" @disabled($product->stock < 1) class="w-full rounded-lg bg-brand py-2 text-xs font-semibold text-white hover:bg-brand-dark disabled:opacity-50">
                    Add to Cart
                </button>
            </form>
            <button type="button" class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-500 hover:border-brand hover:text-brand" aria-label="Wishlist">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
            </button>
        </div>
    </div>
</div>
