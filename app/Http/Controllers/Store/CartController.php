<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CartItemRequest;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class CartController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function index(): View
    {
        $cart = $this->cartService->getCart()->load(['items.product.category']);
        $shippingFee = (float) config('shophub.shipping_fee', 50);

        return view('store.cart', compact('cart', 'shippingFee'));
    }

    public function store(CartItemRequest $request, Product $product): RedirectResponse
    {
        try {
            $this->cartService->add($product, $request->integer('quantity'));
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('cart.index')->with('success', 'Added to cart.');
    }

    public function update(CartItemRequest $request, CartItem $cartItem): RedirectResponse
    {
        $this->assertOwnsItem($cartItem);

        try {
            $this->cartService->update($cartItem, $request->integer('quantity'));
        } catch (InvalidArgumentException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Cart updated.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        $this->assertOwnsItem($cartItem);
        $this->cartService->remove($cartItem);

        return back()->with('success', 'Item removed.');
    }

    private function assertOwnsItem(CartItem $cartItem): void
    {
        $cart = $this->cartService->getCart();
        abort_unless($cartItem->cart_id === $cart->id, 403);
    }
}
