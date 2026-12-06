@extends('layouts.store')

@section('title', 'Contact')

@section('content')
<section class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h1 class="text-3xl font-bold text-gray-900">Contact Us</h1>
    <p class="mt-2 text-gray-600">Questions about orders, shipping, or returns? We are happy to help.</p>
    <div class="mt-8 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm space-y-3 text-sm text-gray-700">
        <p><span class="font-semibold">Email:</span> support@shophub.test</p>
        <p><span class="font-semibold">Phone:</span> +880 1700-000000</p>
        <p><span class="font-semibold">Hours:</span> Sat–Thu, 9:00 AM – 8:00 PM</p>
    </div>
    <form class="mt-8 space-y-4 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm" onsubmit="event.preventDefault(); alert('Message sent! We will get back to you soon.'); this.reset();">
        <input type="text" required placeholder="Your name" class="w-full rounded-lg border-gray-200 text-sm">
        <input type="email" required placeholder="Email address" class="w-full rounded-lg border-gray-200 text-sm">
        <textarea required rows="4" placeholder="How can we help?" class="w-full rounded-lg border-gray-200 text-sm"></textarea>
        <button type="submit" class="rounded-full bg-brand px-5 py-2.5 text-sm font-semibold text-white hover:bg-brand-dark">Send message</button>
    </form>
</section>
@endsection
