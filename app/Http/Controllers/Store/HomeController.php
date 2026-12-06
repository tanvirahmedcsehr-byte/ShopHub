<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        $featured = $this->productQuery()->latest()->take(6)->get();
        $bestSellers = $this->productQuery()->orderByDesc('reviews_count')->take(6)->get();
        $newArrivals = $this->productQuery()->latest()->take(6)->get();
        $onSale = $this->productQuery()->onSale()->take(6)->get();

        return view('store.home', compact('categories', 'featured', 'bestSellers', 'newArrivals', 'onSale'));
    }

    private function productQuery(): Builder
    {
        return Product::query()
            ->active()
            ->with('category')
            ->withAvg('approvedReviews as reviews_avg_rating', 'rating')
            ->withCount(['approvedReviews as reviews_count']);
    }
}
