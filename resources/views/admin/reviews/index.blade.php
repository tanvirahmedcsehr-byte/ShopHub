@extends('layouts.admin')
@section('title', 'Reviews')
@section('heading', 'Reviews')
@section('content')
<form method="GET" class="mb-4 flex flex-wrap gap-2" @change="$el.requestSubmit()">
    <select name="rating" class="rounded-lg border-slate-300 text-sm">
        <option value="">All ratings</option>
        @for($i = 5; $i >= 1; $i--)
            <option value="{{ $i }}" @selected((string) request('rating') === (string) $i)>{{ $i }} stars</option>
        @endfor
    </select>
    <select name="approved" class="rounded-lg border-slate-300 text-sm">
        <option value="">All visibility</option>
        <option value="1" @selected(request('approved') === '1')>Visible</option>
        <option value="0" @selected(request('approved') === '0')>Hidden</option>
    </select>
</form>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Product</th>
                <th class="px-4 py-2">User</th>
                <th class="px-4 py-2">Rating</th>
                <th class="px-4 py-2">Comment</th>
                <th class="px-4 py-2">Visible</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($reviews as $review)
                <tr class="border-t align-top">
                    <td class="px-4 py-2">{{ $review->product->name }}</td>
                    <td class="px-4 py-2">{{ $review->user->name }}</td>
                    <td class="px-4 py-2">{{ $review->rating }}/5</td>
                    <td class="px-4 py-2 max-w-xs">{{ $review->comment }}</td>
                    <td class="px-4 py-2">{{ $review->is_approved ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-2 text-right space-x-2 whitespace-nowrap">
                        @if(! $review->is_approved)
                            <form method="POST" action="{{ route('admin.reviews.approve', $review) }}" class="inline">@csrf<button class="text-emerald-700">Approve</button></form>
                        @else
                            <form method="POST" action="{{ route('admin.reviews.hide', $review) }}" class="inline">@csrf<button class="text-amber-700">Hide</button></form>
                        @endif
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" class="inline" onsubmit="return confirm('Delete review?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $reviews->links() }}</div>
@endsection
