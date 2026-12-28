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

        $source = null;
        if (str_starts_with((string) $product->demo_key, 'eforge-')) {
            $catalog = json_decode(file_get_contents(database_path('seeders/eforge.json')), true, flags: JSON_THROW_ON_ERROR);
            $source = collect($catalog)->firstWhere('key', substr($product->demo_key, 7))['source'] ?? null;
        }

        return view('products.show', ['source' => $source, 'product' => $product->load('category', 'images')]);
    }
}
