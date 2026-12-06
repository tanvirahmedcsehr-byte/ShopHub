<?php

namespace App\Providers;

use App\Listeners\MergeCartOnLogin;
use App\Models\Category;
use App\Services\CartService;
use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Event::listen(Login::class, MergeCartOnLogin::class);

        View::composer('layouts.store', function ($view) {
            $cartCount = 0;

            try {
                $cartCount = app(CartService::class)->getCart()->load('items')->itemCount();
            } catch (\Throwable) {
                $cartCount = 0;
            }

            $view->with([
                'cartCount' => $cartCount,
                'navCategories' => Category::query()->active()->orderBy('name')->get(),
            ]);
        });
    }
}

