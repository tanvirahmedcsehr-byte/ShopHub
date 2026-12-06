<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use InvalidArgumentException;

class CartService
{
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = Session::getId();

        return Cart::firstOrCreate(
            ['session_id' => $sessionId, 'user_id' => null],
        );
    }

    public function mergeSessionCartIntoUser(User $user): void
    {
        $sessionId = Session::getId();
        $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $user->id]);

        foreach ($guestCart->items as $item) {
            $existing = $userCart->items()->where('product_id', $item->product_id)->first();

            if ($existing) {
                $existing->update([
                    'quantity' => min($existing->quantity + $item->quantity, $item->product->stock),
                ]);
            } else {
                $userCart->items()->create([
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                ]);
            }
        }

        $guestCart->items()->delete();
        $guestCart->delete();
    }

    public function add(Product $product, int $quantity = 1): CartItem
    {
        if (! $product->is_active) {
            throw new InvalidArgumentException('This product is unavailable.');
        }

        if ($product->stock < 1) {
            throw new InvalidArgumentException('This product is out of stock.');
        }

        $cart = $this->getCart()->load('items');
        $item = $cart->items()->where('product_id', $product->id)->first();
        $newQty = ($item?->quantity ?? 0) + $quantity;

        if ($newQty > $product->stock) {
            throw new InvalidArgumentException('Not enough stock available.');
        }

        if ($item) {
            $item->update(['quantity' => $newQty]);

            return $item->fresh();
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => $quantity,
        ]);
    }

    public function update(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            $item->delete();

            return;
        }

        $product = $item->product;

        if (! $product->is_active) {
            throw new InvalidArgumentException($product->name.' is no longer available.');
        }

        if ($product->stock < 1) {
            throw new InvalidArgumentException($product->name.' is out of stock and cannot be purchased.');
        }

        if ($quantity > $product->stock) {
            throw new InvalidArgumentException('Only '.$product->stock.' left for '.$product->name.'.');
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        $item->delete();
    }

    public function clear(Cart $cart): void
    {
        $cart->items()->delete();
    }
}
