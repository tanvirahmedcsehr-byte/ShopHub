<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'approvedReviews.user']);
        $product->loadAvg('approvedReviews as reviews_avg_rating', 'rating');
        $product->loadCount(['approvedReviews as reviews_count']);

        $related = Product::query()
            ->active()
            ->with('category')
            ->withAvg('approvedReviews as reviews_avg_rating', 'rating')
            ->withCount(['approvedReviews as reviews_count'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->take(4)
            ->get();

        return view('store.product', compact('product', 'related'));
    }
}
