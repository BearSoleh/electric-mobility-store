<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\Catalog\ProductMediaStorage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProductMediaController extends Controller
{
    public function __construct(private ProductMediaStorage $media) {}

    private function allow(Product $product): void
    {
        abort_unless(auth()->user()?->isAdmin() || Product::visible()->whereKey($product->id)->exists(), 404);
    }

    public function main(Product $product): BinaryFileResponse
    {
        $this->allow($product);
        abort_unless($product->main_image_path, 404);

        return $this->media->response($product->main_image_path);
    }

    public function gallery(Product $product, ProductImage $image): BinaryFileResponse
    {
        $this->allow($product);
        abort_unless($image->product_id === $product->id, 404);

        return $this->media->response($image->image_path);
    }
}
