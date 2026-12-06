@extends('layouts.store')
@section('title', $activeCategory?->name ?? 'Shop')
@section('content')
@if($activeCategory)
    <section class="relative overflow-hidden bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 grid md:grid-cols-2 gap-6 items-center">
            <div>
                <nav class="text-sm text-slate-500 mb-3">
                    <a href="{{ route('home') }}" class="hover:text-[#16A34A]">Home</a> /
                    <a href="{{ route('shop.index') }}" class="hover:text-[#16A34A]">Shop</a> /
                    <span class="text-gray-900">{{ $activeCategory->name }}</span>
                </nav>
                <h1 class="text-3xl font-bold">{{ $activeCategory->name }}</h1>
                <p class="mt-2 text-slate-600">{{ $activeCategory->description }}</p>
            </div>
            @if($activeCategory->image)
                <img src="{{ $activeCategory->image }}" alt="" class="h-48 w-full rounded-2xl object-cover">
            @endif
        </div>
    </section>
@endif

<div
    class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10"
    x-data="{
        filtersOpen: false,
        debounceTimer: null,
        applyNow($form) {
            $form.requestSubmit();
        },
        applySoon($form, delay = 450) {
            clearTimeout(this.debounceTimer);
            this.debounceTimer = setTimeout(() => this.applyNow($form), delay);
        }
    }"
>
    <div class="flex flex-col lg:flex-row gap-8">
        <aside class="lg:w-72 shrink-0">
            @unless($activeCategory)
                <h1 class="text-3xl font-bold text-gray-900">Shop</h1>
                <p class="text-sm text-slate-500 mt-1">Search and filter the catalog.</p>
            @endunless

            <button type="button" class="mt-4 lg:hidden rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium" @click="filtersOpen = !filtersOpen">Filters</button>

            <form method="GET" :class="{'hidden': !filtersOpen}" class="mt-4 lg:!block space-y-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                @if($activeCategory)
                    <input type="hidden" name="category" value="{{ $activeCategory->slug }}">
                @endif
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Search</label>
                    <input type="search" name="q" value="{{ request('q') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @input="applySoon($event.target.form)" @search="applyNow($event.target.form)">
                </div>
                @unless($activeCategory)
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Category</label>
                    <select name="category" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @change="applyNow($event.target.form)">
                        <option value="">All</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endunless
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Min</label>
                        <input type="number" name="min_price" value="{{ request('min_price') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @input="applySoon($event.target.form)" @change="applyNow($event.target.form)">
                    </div>
                    <div>
                        <label class="text-xs font-semibold uppercase text-slate-500">Max</label>
                        <input type="number" name="max_price" value="{{ request('max_price') }}" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @input="applySoon($event.target.form)" @change="applyNow($event.target.form)">
                    </div>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Min rating</label>
                    <select name="min_rating" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @change="applyNow($event.target.form)">
                        <option value="">Any</option>
                        @foreach([5,4,3] as $rating)
                            <option value="{{ $rating }}" @selected((string) request('min_rating') === (string) $rating)>{{ $rating }}+ stars</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Sort</label>
                    <select name="sort" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @change="applyNow($event.target.form)">
                        <option value="newest" @selected($sort === 'newest')>Newest</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Price: Low to High</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Price: High to Low</option>
                    </select>
                </div>
                <input type="hidden" name="view" value="{{ $viewMode }}">
                <div>
                    <label class="text-xs font-semibold uppercase text-slate-500">Stock</label>
                    <select name="stock" class="mt-1 w-full rounded-lg border-gray-200 text-sm" @change="applyNow($event.target.form)">
                        <option value="">All availability</option>
                        <option value="in" @selected(request('stock') === 'in')>In stock</option>
                        <option value="low" @selected(request('stock') === 'low')>Low stock</option>
                        <option value="out" @selected(request('stock') === 'out')>Out of stock</option>
                    </select>
                </div>
                <label class="flex items-center gap-2 text-sm">
                    <input type="checkbox" name="on_sale" value="1" @checked(request()->boolean('on_sale')) @change="applyNow($event.target.form)">
                    On sale / discount
                </label>
                <a href="{{ $activeCategory ? route('categories.show', $activeCategory->slug) : route('shop.index') }}" class="block text-center text-sm text-slate-500 hover:text-[#16A34A]">Clear all filters</a>
            </form>
        </aside>

        <div class="flex-1">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <p class="text-sm text-slate-500">{{ $products->total() }} products</p>
                <div class="flex items-center gap-2 text-sm">
                    <a href="{{ request()->fullUrlWithQuery(['view' => 'grid']) }}" class="rounded-lg border px-3 py-1.5 {{ $viewMode === 'grid' ? 'border-[#16A34A] text-[#16A34A]' : 'border-gray-200' }}">Grid</a>
                    <a href="{{ request()->fullUrlWithQuery(['view' => 'list']) }}" class="rounded-lg border px-3 py-1.5 {{ $viewMode === 'list' ? 'border-[#16A34A] text-[#16A34A]' : 'border-gray-200' }}">List</a>
                </div>
            </div>
            <div class="{{ $viewMode === 'list' ? 'space-y-4' : 'grid grid-cols-2 xl:grid-cols-3 gap-4' }}">
                @forelse($products as $product)
                    <x-store.product-card :product="$product" :layout="$viewMode" />
                @empty
                    <p class="text-slate-600 col-span-full">No products match your filters.</p>
                @endforelse
            </div>
            <div class="mt-8">{{ $products->links() }}</div>
        </div>
    </div>
</div>
@endsection
