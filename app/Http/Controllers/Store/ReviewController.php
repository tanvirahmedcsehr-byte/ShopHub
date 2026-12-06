<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;

class ReviewController extends Controller
{
    public function store(StoreReviewRequest $request, Product $product): RedirectResponse
    {
        abort_unless($product->is_active, 404);

        $exists = Review::query()
            ->where('product_id', $product->id)
            ->where('user_id', $request->user()->id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'You already reviewed this product.');
        }

        Review::create([
            'product_id' => $product->id,
            'user_id' => $request->user()->id,
            'rating' => $request->integer('rating'),
            'comment' => $request->string('comment')->toString(),
            'is_approved' => true,
        ]);

        return back()->with('success', 'Thanks for your review.');
    }
}
