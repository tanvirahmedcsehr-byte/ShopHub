<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Order;
use App\Services\CartService;
use App\Services\CheckoutService;
use App\Services\Payments\PaymentManager;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use InvalidArgumentException;

class CheckoutController extends Controller
{
    public function __construct(
        private CartService $cartService,
        private CheckoutService $checkoutService,
        private PaymentManager $paymentManager,
    ) {}

    public function create(): View|RedirectResponse
    {
        $cart = $this->cartService->getCart()->load(['items.product']);

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $shippingFee = (float) config('shophub.shipping_fee', 50);
        $methods = $this->paymentManager->methods();

        return view('store.checkout', compact('cart', 'shippingFee', 'methods'));
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        try {
            $order = $this->checkoutService->placeOrder($request->user(), $request->validated());
        } catch (InvalidArgumentException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('checkout.confirmation', $order)
            ->with('success', 'Order placed successfully.');
    }

    public function confirmation(Order $order): View
    {
        $this->authorize('view', $order);
        $order->load(['items', 'paymentSubmission']);

        return view('store.confirmation', compact('order'));
    }
}
