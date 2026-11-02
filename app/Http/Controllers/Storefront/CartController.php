<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\CartQuantityRequest;
use App\Models\Product;
use App\Services\Cart\SessionCart;
use App\Support\DemoCommerce;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private SessionCart $cart) {}

    public function index(Request $request): View
    {
        return view('cart.index', ['cart' => $this->cart->snapshot(), 'shippingFee' => DemoCommerce::shippingFee()]);
    }

    public function store(CartQuantityRequest $request, Product $product): RedirectResponse
    {
        $this->cart->add($product, (int) $request->validated('quantity'));

        return to_route('cart.index')->with('status', 'Added to cart.');
    }

    public function update(CartQuantityRequest $request, int $productId): RedirectResponse
    {
        $this->cart->update($productId, (int) $request->validated('quantity'));

        return to_route('cart.index')->with('status', 'Cart quantity updated.');
    }

    public function destroy(Request $request, int $productId): RedirectResponse
    {
        $this->cart->remove($productId);

        return to_route('cart.index')->with('status', 'Item removed from your cart.');
    }
}
