@extends('layouts.admin')
@section('title', 'Categories')
@section('heading', 'Categories')
@section('content')
<div class="mb-4 text-right">
    <a href="{{ route('admin.categories.create') }}" class="rounded-lg bg-emerald-700 text-white px-4 py-2 text-sm">Add category</a>
</div>
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Slug</th>
                <th class="px-4 py-2">Products</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $category)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $category->name }}</td>
                    <td class="px-4 py-2">{{ $category->slug }}</td>
                    <td class="px-4 py-2">{{ $category->products_count }}</td>
                    <td class="px-4 py-2 text-right space-x-2">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="text-emerald-700">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Delete category?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $categories->links() }}</div>
@endsection
