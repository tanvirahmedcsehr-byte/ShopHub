@extends('layouts.admin')
@section('title', 'Customers')
@section('heading', 'Customers')
@section('content')
<div class="rounded-xl bg-white shadow-sm overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 text-left">
            <tr>
                <th class="px-4 py-2">Name</th>
                <th class="px-4 py-2">Email</th>
                <th class="px-4 py-2">Orders</th>
                <th class="px-4 py-2">Joined</th>
                <th class="px-4 py-2"></th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
                <tr class="border-t">
                    <td class="px-4 py-2">{{ $user->name }}</td>
                    <td class="px-4 py-2">{{ $user->email }}</td>
                    <td class="px-4 py-2">{{ $user->orders_count }}</td>
                    <td class="px-4 py-2">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-2 text-right"><a href="{{ route('admin.users.show', $user) }}" class="text-emerald-700">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $users->links() }}</div>
@endsection
