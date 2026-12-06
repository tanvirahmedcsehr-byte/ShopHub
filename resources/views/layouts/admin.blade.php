<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') — ShopHub Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=outfit:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-[Outfit] antialiased bg-slate-100 text-slate-900">
<div class="min-h-screen flex">
    <aside class="w-64 bg-slate-900 text-slate-100 p-5 hidden md:block">
        <a href="{{ route('admin.dashboard') }}" class="text-xl font-semibold tracking-tight">ShopHub Admin</a>
        <nav class="mt-8 space-y-2 text-sm">
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.products.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.products.index') }}">Products</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.categories.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.categories.index') }}">Categories</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.orders.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.orders.index') }}">Orders</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.payments.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.payments.index') }}">Payments</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.reviews.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.reviews.index') }}">Reviews</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 {{ request()->routeIs('admin.users.*') ? 'bg-slate-800' : '' }}" href="{{ route('admin.users.index') }}">Customers</a>
            <a class="block rounded px-3 py-2 hover:bg-slate-800 mt-6" href="{{ route('home') }}">View store</a>
        </nav>
    </aside>
    <div class="flex-1">
        <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
            <h1 class="text-lg font-semibold">@yield('heading', 'Admin')</h1>
            <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-slate-600 hover:text-slate-900">Logout</button></form>
        </header>
        <div class="p-6">
            @if(session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="mb-4 rounded-lg bg-red-50 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
</div>
</body>
</html>
