<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        return $this->listing($request);
    }

    public function category(Category $category, Request $request): View
    {
        abort_unless($category->is_active, 404);

        $request->merge(['category' => $category->slug]);

        return $this->listing($request, $category);
    }

    private function listing(Request $request, ?Category $activeCategory = null): View
    {
        $categories = Category::query()->active()->orderBy('name')->get();

        $query = Product::query()
            ->active()
            ->with('category')
            ->withAvg('approvedReviews as reviews_avg_rating', 'rating')
            ->withCount(['approvedReviews as reviews_count']);

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where('name', 'like', '%'.$search.'%');
        }

        if ($category = $request->string('category')->toString()) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $category)->active());
        }

        if ($request->filled('min_price')) {
            $query->where('price', '>=', (float) $request->input('min_price'));
        }

        if ($request->filled('max_price')) {
            $query->where('price', '<=', (float) $request->input('max_price'));
        }

        if ($request->filled('stock')) {
            $query->stockStatus($request->string('stock')->toString());
        } elseif ($request->boolean('in_stock')) {
            $query->where('stock', '>', 0);
        }

        if ($request->boolean('on_sale')) {
            $query->onSale();
        }

        if ($request->filled('min_rating')) {
            $minRating = (float) $request->input('min_rating');
            $query->whereIn('id', function ($q) use ($minRating) {
                $q->select('product_id')
                    ->from('reviews')
                    ->where('is_approved', true)
                    ->groupBy('product_id')
                    ->havingRaw('AVG(rating) >= ?', [$minRating]);
            });
        }

        $sort = $request->string('sort')->toString() ?: 'newest';
        match ($sort) {
            'price_asc' => $query->orderBy('price'),
            'price_desc' => $query->orderByDesc('price'),
            default => $query->latest(),
        };

        $viewMode = $request->string('view')->toString() === 'list' ? 'list' : 'grid';
        $products = $query->paginate(12)->withQueryString();

        return view('store.shop', [
            'products' => $products,
            'categories' => $categories,
            'sort' => $sort,
            'viewMode' => $viewMode,
            'activeCategory' => $activeCategory,
        ]);
    }
}
