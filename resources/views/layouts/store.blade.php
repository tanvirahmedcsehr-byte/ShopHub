<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'ShopHub') — ShopHub</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root {
            --brand: #16A34A;
            --brand-dark: #15803D;
            --brand-soft: #F0FDF4;
            --ink: #111827;
            --muted: #64748B;
            --border: #E5E7EB;
            --surface: #F8FAFC;
        }
        body { font-family: Inter, ui-sans-serif, system-ui, sans-serif; color: var(--ink); background: #fff; }
        .bg-brand { background-color: var(--brand); }
        .text-brand { color: var(--brand); }
        .hover\:bg-brand-dark:hover { background-color: var(--brand-dark); }
        [x-cloak]{display:none!important}
    </style>
</head>
<body class="antialiased" x-data="{ catsOpen: false, mobileOpen: false }">
    <div class="bg-brand text-white text-xs sm:text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <p class="font-medium truncate">Free shipping on orders over 1,000 BDT!</p>
            <div class="hidden sm:flex items-center gap-3 shrink-0">
                <a href="{{ auth()->check() ? route('account.orders') : route('login') }}" class="hover:underline">Track Your Order</a>
                <span class="opacity-50">|</span>
                <a href="{{ route('contact') }}" class="hover:underline">Help</a>
                <span class="opacity-50">|</span>
                <a href="{{ route('contact') }}" class="hover:underline">Contact</a>
            </div>
        </div>
    </div>

    <header class="border-b border-[var(--border)] bg-white sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex h-[72px] items-center gap-4 lg:gap-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-brand text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    </span>
                    <span class="text-xl font-bold tracking-tight text-brand">ShopHub</span>
                </a>

                <form action="{{ route('shop.index') }}" method="GET" class="hidden md:flex flex-1 max-w-2xl">
                    <div class="flex w-full overflow-hidden rounded-full border border-[var(--border)] bg-white shadow-sm focus-within:ring-2 focus-within:ring-[var(--brand)]/30">
                        <input type="search" name="q" value="{{ request('q') }}" placeholder="Search for products..." class="w-full border-0 bg-transparent px-5 py-2.5 text-sm focus:ring-0">
                        <button type="submit" class="bg-brand px-4 text-white hover:bg-brand-dark" aria-label="Search">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M11 18a7 7 0 100-14 7 7 0 000 14z"/></svg>
                        </button>
                    </div>
                </form>

                <div class="ml-auto flex items-center gap-3 sm:gap-5 text-sm">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="hidden lg:inline text-slate-600 hover:text-brand">Admin</a>
                        @endif
                        <a href="{{ route('account.dashboard') }}" class="hidden sm:flex items-center gap-1.5 text-slate-700 hover:text-brand">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="hidden lg:inline">Account</span>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:flex items-center gap-1.5 text-slate-700 hover:text-brand">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span class="hidden lg:inline">Login / Register</span>
                        </a>
                    @endauth

                    <span class="hidden sm:inline-flex text-slate-400" title="Wishlist coming soon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    </span>

                    <a href="{{ route('cart.index') }}" class="relative inline-flex text-slate-700 hover:text-brand" aria-label="Cart">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z"/></svg>
                        @if(($cartCount ?? 0) > 0)
                            <span class="absolute -right-2 -top-2 flex h-4 min-w-4 items-center justify-center rounded-full bg-red-500 px-1 text-[10px] font-semibold text-white">{{ $cartCount }}</span>
                        @endif
                    </a>

                    <button type="button" class="md:hidden text-slate-700" @click="mobileOpen = !mobileOpen" aria-label="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="border-t border-[var(--border)] bg-white">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex h-12 items-center gap-6">
                    <div class="relative">
                        <button type="button" @click="catsOpen = !catsOpen" class="inline-flex items-center gap-2 rounded-md bg-brand px-3 py-1.5 text-sm font-semibold text-white hover:bg-brand-dark">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                            All Categories
                        </button>
                        <div x-show="catsOpen" @click.outside="catsOpen = false" x-cloak class="absolute left-0 top-full z-50 mt-2 w-56 rounded-xl border border-[var(--border)] bg-white py-2 shadow-xl">
                            @foreach($navCategories ?? [] as $category)
                                <a href="{{ route('categories.show', $category->slug) }}" class="block px-4 py-2 text-sm text-slate-700 hover:bg-[var(--brand-soft)] hover:text-brand">{{ $category->name }}</a>
                            @endforeach
                            <a href="{{ route('shop.index') }}" class="block border-t border-[var(--border)] px-4 py-2 text-sm font-medium text-brand">View all products</a>
                        </div>
                    </div>
                    <nav class="hidden md:flex items-center gap-6 text-sm font-medium text-slate-700">
                        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-brand border-b-2 border-brand pb-3 pt-3' : 'hover:text-brand pb-3 pt-3' }}">Home</a>
                        <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'text-brand border-b-2 border-brand pb-3 pt-3' : 'hover:text-brand pb-3 pt-3' }}">Shop</a>
                        <a href="{{ route('shop.index') }}#categories" class="hover:text-brand pb-3 pt-3">Categories</a>
                        <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'text-brand border-b-2 border-brand pb-3 pt-3' : 'hover:text-brand pb-3 pt-3' }}">About</a>
                        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'text-brand border-b-2 border-brand pb-3 pt-3' : 'hover:text-brand pb-3 pt-3' }}">Contact</a>
                    </nav>
                </div>
            </div>
        </div>

        <div x-show="mobileOpen" x-cloak class="md:hidden border-t border-[var(--border)] bg-white px-4 py-4 space-y-3">
            <form action="{{ route('shop.index') }}" method="GET">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search products..." class="w-full rounded-full border-gray-200 text-sm">
            </form>
            <a href="{{ route('home') }}" class="block text-sm font-medium">Home</a>
            <a href="{{ route('shop.index') }}" class="block text-sm font-medium">Shop</a>
            <a href="{{ route('about') }}" class="block text-sm font-medium">About</a>
            <a href="{{ route('contact') }}" class="block text-sm font-medium">Contact</a>
            @auth
                <a href="{{ route('account.dashboard') }}" class="block text-sm font-medium text-brand">My Account</a>
            @else
                <a href="{{ route('login') }}" class="block text-sm font-medium text-brand">Login / Register</a>
            @endauth
        </div>
    </header>

    @if(session('success') || session('error'))
        <div class="max-w-7xl mx-auto px-4 pt-4">
            @if(session('success'))
                <div class="rounded-xl bg-emerald-50 text-emerald-900 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="rounded-xl bg-red-50 text-red-900 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
        </div>
    @endif

    <main>@yield('content')</main>

    <footer class="mt-16 bg-[#0F172A] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid gap-10 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-lg bg-brand">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                        </span>
                        <span class="text-lg font-bold">ShopHub</span>
                    </div>
                    <p class="mt-3 text-sm text-white/70 leading-relaxed">Your one-stop destination for groceries, fashion, organic food, electronics & gadgets.</p>
                </div>
                <div>
                    <h3 class="font-semibold mb-3">Quick Links</h3>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li><a class="hover:text-white" href="{{ route('home') }}">Home</a></li>
                        <li><a class="hover:text-white" href="{{ route('shop.index') }}">Shop</a></li>
                        <li><a class="hover:text-white" href="{{ route('about') }}">About</a></li>
                        <li><a class="hover:text-white" href="{{ route('contact') }}">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-3">Categories</h3>
                    <ul class="space-y-2 text-sm text-white/70">
                        @foreach($navCategories ?? [] as $category)
                            <li><a class="hover:text-white" href="{{ route('categories.show', $category->slug) }}">{{ $category->name }}</a></li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-3">Customer Service</h3>
                    <ul class="space-y-2 text-sm text-white/70">
                        <li><a class="hover:text-white" href="{{ route('contact') }}">FAQs</a></li>
                        <li><a class="hover:text-white" href="{{ route('contact') }}">Shipping Policy</a></li>
                        <li><a class="hover:text-white" href="{{ route('contact') }}">Return Policy</a></li>
                        <li><a class="hover:text-white" href="{{ route('contact') }}">Privacy Policy</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="font-semibold mb-3">Newsletter</h3>
                    <p class="text-sm text-white/70 mb-3">Get deals and new arrivals in your inbox.</p>
                    <form class="flex overflow-hidden rounded-lg bg-white" onsubmit="event.preventDefault(); this.reset(); alert('Thanks for subscribing!');">
                        <input type="email" required placeholder="Your email" class="w-full border-0 px-3 py-2 text-sm text-gray-800 focus:ring-0">
                        <button type="submit" class="bg-brand px-3 text-sm font-semibold text-white hover:bg-brand-dark">Subscribe</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/60">
                <p>&copy; {{ date('Y') }} ShopHub. All rights reserved.</p>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded bg-white/10 px-2 py-1">COD</span>
                    <span class="rounded bg-pink-600/80 px-2 py-1 text-white">bKash</span>
                    <span class="rounded bg-orange-500/90 px-2 py-1 text-white">Nagad</span>
                    <span class="rounded bg-white/10 px-2 py-1">Bank Transfer</span>
                </div>
            </div>
        </div>
    </footer>
    <script src="https://admin-2.manobik.com/livechat-loader.js"></script>
</body>
</html>
