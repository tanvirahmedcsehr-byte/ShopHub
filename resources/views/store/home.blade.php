@extends('layouts.store')
@section('title', 'Home')
@section('content')
<section class="relative overflow-hidden bg-gradient-to-r from-[#ECFDF5] via-[#F0FDF4] to-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-8 items-center min-h-[420px] py-12 lg:py-16">
            <div>
                <p class="inline-flex rounded-full bg-white px-3 py-1 text-xs font-semibold text-[#16A34A] ring-1 ring-[#16A34A]/15">New season deals live now</p>
                <h1 class="mt-4 text-4xl sm:text-5xl font-bold leading-tight text-gray-900">Your One-Stop<br>Shopping Destination</h1>
                <p class="mt-4 max-w-md text-base text-slate-600">Groceries, Fashion, Electronics & More – All in One Place!</p>
                <a href="{{ route('shop.index') }}" class="mt-8 inline-flex items-center gap-2 rounded-full bg-[#16A34A] px-6 py-3 text-sm font-semibold text-white hover:bg-[#15803D]">
                    Shop Now
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
            </div>
            <div class="relative mx-auto max-w-lg">
                <img src="https://images.unsplash.com/photo-1604719312566-8912e9227c6a?auto=format&fit=crop&w=1000&q=80" alt="Shopping cart" class="w-full rounded-3xl object-cover shadow-2xl">
                <div class="absolute -right-2 top-6 flex h-24 w-24 items-center justify-center rounded-full bg-[#16A34A] text-center text-white shadow-xl sm:h-28 sm:w-28">
                    <div><p class="text-[10px] uppercase opacity-90">Up to</p><p class="text-xl font-bold sm:text-2xl">50% OFF</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section id="categories" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="text-center">
        <h2 class="text-2xl sm:text-3xl font-bold">Shop by Category</h2>
        <p class="mt-2 text-sm text-slate-500">Browse our wide range of products</p>
    </div>
    <div class="mt-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
        @foreach($categories as $category)
            <a href="{{ route('categories.show', $category->slug) }}" class="rounded-2xl border border-gray-200 bg-white p-4 text-center shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                <div class="mx-auto mb-3 h-20 w-20 overflow-hidden rounded-2xl bg-[#F0FDF4]">
                    <img src="{{ $category->image }}" alt="{{ $category->name }}" class="h-full w-full object-cover" loading="lazy">
                </div>
                <p class="text-sm font-semibold">{{ $category->name }}</p>
                <p class="text-xs text-slate-400">{{ $category->products_count }} items</p>
            </a>
        @endforeach
    </div>
</section>

<section class="bg-[#F8FAFC] py-14" x-data="{ tab: 'featured' }">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-2xl sm:text-3xl font-bold">Featured Products</h2>
            <p class="mt-2 text-sm text-slate-500">Handpicked items customers love</p>
        </div>
        <div class="mt-6 flex flex-wrap justify-center gap-2">
            @foreach(['featured' => 'All', 'best' => 'Best Seller', 'new' => 'New Arrivals', 'sale' => 'On Sale'] as $key => $label)
                <button type="button" @click="tab = '{{ $key }}'" :class="tab === '{{ $key }}' ? 'bg-[#16A34A] text-white' : 'bg-white text-slate-600'" class="rounded-full px-4 py-1.5 text-sm font-medium shadow-sm">{{ $label }}</button>
            @endforeach
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4" x-show="tab === 'featured'">
            @foreach($featured as $product)<x-store.product-card :product="$product" />@endforeach
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4" x-show="tab === 'best'" x-cloak>
            @foreach($bestSellers as $product)<x-store.product-card :product="$product" />@endforeach
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4" x-show="tab === 'new'" x-cloak>
            @foreach($newArrivals as $product)<x-store.product-card :product="$product" />@endforeach
        </div>
        <div class="mt-8 grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-4" x-show="tab === 'sale'" x-cloak>
            @forelse($onSale as $product)
                <x-store.product-card :product="$product" />
            @empty
                <p class="col-span-full text-center text-slate-500">No sale products right now.</p>
            @endforelse
        </div>
        <div class="mt-8 text-center">
            <a href="{{ route('shop.index') }}" class="inline-flex rounded-full border border-[#16A34A] px-5 py-2 text-sm font-semibold text-[#16A34A] hover:bg-[#16A34A] hover:text-white">View all products</a>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
    <div class="grid md:grid-cols-2 gap-5">
        <a href="{{ route('categories.show', 'organic-food') }}" class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-orange-100 to-amber-50 p-8 min-h-[220px]">
            <h3 class="text-2xl font-bold">Fresh & Healthy<br>Organic Food</h3>
            <p class="mt-2 text-sm text-slate-600">Farm-fresh picks for your daily table.</p>
            <span class="mt-5 inline-flex rounded-full bg-[#16A34A] px-4 py-2 text-xs font-semibold text-white">Shop Now</span>
        </a>
        <a href="{{ route('categories.show', 'electronics') }}" class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-sky-100 to-cyan-50 p-8 min-h-[220px]">
            <h3 class="text-2xl font-bold">Latest Electronics<br>& Gadgets</h3>
            <p class="mt-2 text-sm text-slate-600">Upgrade your tech with hot new arrivals.</p>
            <span class="mt-5 inline-flex rounded-full bg-[#16A34A] px-4 py-2 text-xs font-semibold text-white">Shop Now</span>
        </a>
    </div>
</section>

<section class="bg-[#F8FAFC] py-14">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-8">
            <h2 class="text-2xl sm:text-3xl font-bold">What Our Customers Say</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-5">
            @foreach([['Rafiul Islam','Fast delivery and great product quality.','https://i.pravatar.cc/150?img=12'],['Tania Akter','Love the grocery selection and organic options.','https://i.pravatar.cc/150?img=5'],['Ahnaf Hasan','Electronics arrived well packed. Support was helpful.','https://i.pravatar.cc/150?img=33']] as [$name,$quote,$avatar])
                <div class="rounded-2xl border border-gray-200 bg-white p-6 text-center shadow-sm">
                    <img src="{{ $avatar }}" alt="{{ $name }}" class="mx-auto h-16 w-16 rounded-full object-cover">
                    <p class="mt-3 text-sm text-slate-600">“{{ $quote }}”</p>
                    <p class="mt-4 text-sm font-semibold">{{ $name }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
