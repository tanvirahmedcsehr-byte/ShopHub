@extends('layouts.account')
@section('title', 'Account Settings')
@section('account')
<h1 class="text-2xl font-bold">Account Settings</h1>
<div class="mt-6 space-y-4">
    <a href="{{ route('profile.edit') }}" class="block rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:border-[#16A34A]">
        <p class="font-semibold">Edit profile</p>
        <p class="text-sm text-slate-500 mt-1">Update your name and email.</p>
    </a>
    <a href="{{ route('profile.edit') }}" class="block rounded-2xl border border-gray-200 bg-white p-5 shadow-sm hover:border-[#16A34A]">
        <p class="font-semibold">Password & security</p>
        <p class="text-sm text-slate-500 mt-1">Change your password from the profile page.</p>
    </a>
</div>
@endsection
