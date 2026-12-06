@extends('layouts.store')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid lg:grid-cols-4 gap-8">
        <aside class="lg:col-span-1">
            <div class="rounded-2xl border border-gray-200 bg-white p-4 shadow-sm">
                <p class="font-semibold text-gray-900">{{ auth()->user()->name }}</p>
                <p class="text-xs text-slate-500 mt-1">{{ auth()->user()->email }}</p>
                <nav class="mt-4 space-y-1 text-sm">
                    <a href="{{ route('account.dashboard') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('account.dashboard') ? 'bg-[#F0FDF4] text-[#16A34A] font-medium' : 'hover:bg-slate-50' }}">Dashboard</a>
                    <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('profile.*') ? 'bg-[#F0FDF4] text-[#16A34A] font-medium' : 'hover:bg-slate-50' }}">My Profile</a>
                    <a href="{{ route('account.orders') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('account.orders*') ? 'bg-[#F0FDF4] text-[#16A34A] font-medium' : 'hover:bg-slate-50' }}">My Orders</a>
                    <a href="{{ route('account.payments') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('account.payments') ? 'bg-[#F0FDF4] text-[#16A34A] font-medium' : 'hover:bg-slate-50' }}">Payment Information</a>
                    <a href="{{ route('account.settings') }}" class="block rounded-lg px-3 py-2 {{ request()->routeIs('account.settings') ? 'bg-[#F0FDF4] text-[#16A34A] font-medium' : 'hover:bg-slate-50' }}">Account Settings</a>
                    <form method="POST" action="{{ route('logout') }}" class="pt-2">@csrf<button class="w-full rounded-lg px-3 py-2 text-left text-red-600 hover:bg-red-50">Logout</button></form>
                </nav>
            </div>
        </aside>
        <div class="lg:col-span-3">
            @yield('account')
        </div>
    </div>
</div>
@endsection
