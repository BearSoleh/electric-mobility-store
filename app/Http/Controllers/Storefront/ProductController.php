<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function show(Product $product): View
    {
        abort_unless(Product::visible()->whereKey($product->id)->exists(), 404);

        return view('products.show', ['product' => $product->load('category', 'images')]);
    }
}
