<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;
use Throwable;

class EforgeCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $rows = json_decode(file_get_contents(__DIR__.'/eforge.json'), true, flags: JSON_THROW_ON_ERROR);
        $disk = Storage::disk('catalog');
        $created = [];
        try {
            DB::transaction(function () use ($rows, $disk, &$created) {
                foreach ($rows as $row) {
                    $key = $row['key'];
                    $identity = 'eforge-'.$key;
                    if (Product::withTrashed()->where('demo_key', $identity)->exists()) {
                        continue;
                    }
                    $category = Category::where('demo_key', substr($key, 0, -1))->firstOrFail();
                    $file = __DIR__.'/photos/'.$key.'.jpg';
                    if (!is_file($file) || hash_file('sha256', $file) !== $row['sha256'] || getimagesize($file)[2] !== IMAGETYPE_JPEG) {
                        throw new RuntimeException("Missing or changed photo for $key");
                    }
                    $product = new Product(collect($row)->only([
                        'name', 'brand', 'price', 'short_description', 'motor_w', 'max_range_km', 'battery_v', 'battery_ah',
                    ])->all());
                    $product->forceFill([
                        'category_id' => $category->id,
                        'sku' => strtoupper($identity),
                        'slug' => Str::slug($row['name']),
                        'demo_key' => $identity,
                        'is_demo' => true,
                        'stock_quantity' => $row['available'] ? 5 : 0,
                        'is_active' => true,
                        'is_featured' => in_array($key, ['motorcycle0', 'scooter0', 'bicycle1', 'bike1'], true),
                        'sale_status' => 'standard',
                        'description' => 'Listed specifications and photo from EFORGE Bikes. Range varies with riding conditions. Prices are for reference and stock quantities are simulated.',
                    ])->save();
                    $path = 'products/'.$product->id.'/'.Str::uuid().'.jpg';
                    $created[] = $path;
                    $disk->put($path, file_get_contents($file));
                    $product->forceFill(['main_image_path' => $path])->save();
                }
                // Keep original rows and order references. Hide only unchanged sample names.
                foreach (['bicycle' => 'City Bicycle', 'bike' => 'Compact Electric Bike', 'motorcycle' => 'Electric Motorcycle', 'scooter' => 'Urban Scooter'] as $key => $name) {
                    Product::where('demo_key', $key.'-001')->where('is_demo', true)
                        ->where('name', 'DEMO '.$name)->where('sku', 'DEMO-'.strtoupper($key).'-001')
                        ->update(['is_active' => false, 'is_featured' => false]);
                }
            });
        } catch (Throwable $error) {
            $disk->delete($created);
            throw $error;
        }
    }
}
