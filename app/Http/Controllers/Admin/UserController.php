<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->where('role', 'customer')
            ->withCount('orders')
            ->latest()
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function show(User $user): View
    {
        abort_unless($user->role === 'customer', 404);

        $user->loadCount('orders');
        $orders = $user->orders()->withCount('items')->latest()->paginate(10);

        return view('admin.users.show', compact('user', 'orders'));
    }
}
