@extends('layouts.admin')
@section('title', 'Products')
@section('heading', 'Products')
@section('content')
<div class="flex flex-wrap justify-between gap-3 mb-4">
    <form
        method="GET"
        class="flex flex-wrap gap-2"
        x-data="{ timer: null }"
        @change="if ($event.target.matches('select')) $el.requestSubmit()"
    >
        <input
            type="search"
            name="q"
            value="{{ request('q') }}"
            placeholder="Search products..."
            class="rounded-lg border-slate-300 text-sm"
            @input="clearTimeout(timer); timer = setTimeout(() => $el.requestSubmit(), 450)"
            @search="$el.requestSubmit()"
        >
        <select name="stock" class="rounded-lg border-slate-300 text-sm">
            <option value="">All stock</option>
            <option value="in" @selected(request('stock') === 'in')>In stock</option>
            <option value="low" @selected(request('stock') === 'low')>Low stock</option>
            <option value="out" @selected(request('stock') === 'out')>Out of stock</option>
        </select>
    </form>
    <a href="{{ route('admin.products.create') }}" class="rounded-lg bg-emerald-700 text-white px-4 py-2 text-sm">Add product</a>
</div>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Product</th>
                <th class="px-4 py-2">Category</th>
                <th class="px-4 py-2">Price</th>
                <th class="px-4 py-2">Stock</th>
                <th class="px-4 py-2">Active</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $product)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $product->name }}</td>
                    <td class="px-4 py-2">{{ $product->category->name }}</td>
                    <td class="px-4 py-2">৳{{ number_format($product->price, 2) }}</td>
                    <td class="px-4 py-2">
                        <span class="font-medium">{{ $product->stock }}</span>
                        <span class="ml-2 text-xs {{ $product->isOutOfStock() ? 'text-red-600' : ($product->isLowStock() ? 'text-amber-600' : 'text-emerald-700') }}">{{ $product->stockLabel() }}</span>
                    </td>
                    <td class="px-4 py-2">{{ $product->is_active ? 'Yes' : 'No' }}</td>
                    <td class="px-4 py-2 text-right space-x-2">
                        <a href="{{ route('admin.products.edit', $product) }}" class="text-emerald-700">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Delete product?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $products->links() }}</div>
@endsection
