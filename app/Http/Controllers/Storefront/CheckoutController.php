<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\CheckoutRequest;
use App\Models\Order;
use App\Services\Cart\CheckoutReview;
use App\Services\Cart\SessionCart;
use App\Services\Orders\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(private SessionCart $cart, private CheckoutReview $review, private CheckoutService $checkout) {}

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $this->cart->snapshot();
        if (! $cart->canCheckout) {
            return to_route('cart.index')->withErrors(['checkout' => 'Review your cart before checkout.']);
        }
        $quote = $this->review->issue($request->user(), $cart);

        return view('checkout.index', ['cart' => $cart, 'quote' => $quote, 'shippingFee' => $quote->shippingFee, 'customer' => $request->user()]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $order = $this->checkout->place($request->user(), $request->validated('checkout_key'), $request->validated(), $this->review->current());
        $this->cart->clearIfVersion($order->cart_nonce, $order->cart_version);

        return to_route('checkout.confirmation', $order->order_number, 303);
    }

    public function confirmation(Request $request, Order $order): View
    {
        Gate::authorize('view', $order);

        return view('checkout.confirmation', ['order' => $order->load('items')]);
    }
}
