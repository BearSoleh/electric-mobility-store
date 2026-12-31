<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class WhiteBackdropSeeder extends Seeder
{
    public function run(): void
    {
        $product = Product::where('demo_key', 'eforge-bicycle2')->first();
        $original = $product?->main_image_path;
        $disk = Storage::disk('catalog');

        // Only replace the original seeded photo. Keep any administrator upload.
        if (! $original || ! $disk->exists($original) ||
            hash_file('sha256', $disk->path($original)) !== hash_file('sha256', __DIR__.'/photos/bicycle2.jpg')) {
            return;
        }

        $path = 'products/'.$product->id.'/x1-white.png';
        if (! $disk->put($path, file_get_contents(__DIR__.'/photos/x1-white.png'))) {
            throw new \RuntimeException('Could not store X1 photo.');
        }
        Product::whereKey($product->id)->where('main_image_path', $original)->update(['main_image_path' => $path]);
    }
}
