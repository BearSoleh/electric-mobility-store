<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class DemoCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['bicycle', 'Electric Bicycle', 'DEMO City Bicycle', 'DEMO-BICYCLE-001', '1200.00', 8, 'category-electric-bicycle.png'],
            ['bike', 'Electric Bike', 'DEMO Compact Electric Bike', 'DEMO-BIKE-001', '1800.00', 5, 'category-fat-tyre-ebike.png'],
            ['scooter', 'Electric Scooter', 'DEMO Urban Scooter', 'DEMO-SCOOTER-001', '900.00', 0, 'category-electric-scooter.png'],
            ['motorcycle', 'Electric Motorcycle', 'DEMO Electric Motorcycle', 'DEMO-MOTORCYCLE-001', '4500.00', 3, 'category-electric-motorcycle.png'],
        ];
        $newFiles = [];
        try {
            DB::transaction(function () use ($items, &$newFiles): void {
                foreach ($items as [$key,$categoryName,$name,$sku,$price,$stock,$image]) {
                    $category = Category::where('demo_key', $key)->first();
                    if (! $category) {
                        if (Category::where('slug', Str::slug($categoryName))->exists()) {
                            $this->command?->warn('Skipped demo '.$key.': existing category slug is not owned by this seeder.');

                            continue;
                        }
                        $category = new Category(['name' => $categoryName, 'slug' => Str::slug($categoryName), 'description' => 'Academic demo category. Product imagery and values are illustrative.', 'is_active' => true]);
                        $category->forceFill(['demo_key' => $key])->save();
                    }
                    if (Product::withTrashed()->where('demo_key', $key.'-001')->exists()) {
                        continue;
                    }
                    if (Product::withTrashed()->where(fn ($query) => $query->where('sku', $sku)->orWhere('slug', Str::slug($name)))->exists()) {
                        $this->command?->warn('Skipped demo '.$key.'-001: existing SKU or slug conflict.');

                        continue;
                    }
                    $product = new Product(['category_id' => $category->id, 'name' => $name, 'slug' => Str::slug($name), 'sku' => $sku, 'description' => 'A fictional academic demo entry for exploring the catalogue. This image is an AI-generated category concept. Prices and availability are synthetic test values; no product performance or road-legality claims are made.', 'short_description' => 'An illustrative entry for this academic catalogue.', 'price' => $price, 'stock_quantity' => $stock, 'is_active' => true, 'is_featured' => true, 'sale_status' => 'standard']);
                    $product->forceFill(['demo_key' => $key.'-001', 'is_demo' => true])->save();
                    $path = 'products/'.$product->id.'/'.Str::uuid().'.png';
                    $bytes = file_get_contents(public_path('images/demo/'.$image));
                    if ($bytes === false) {
                        throw new \RuntimeException('Required local demo artwork is missing.');
                    }
                    Storage::disk('catalog')->put($path, $bytes);
                    $newFiles[] = $path;
                    $product->forceFill(['main_image_path' => $path])->save();
                }
            });
        } catch (Throwable $exception) {
            foreach ($newFiles as $path) {
                Storage::disk('catalog')->delete($path);
            } throw $exception;
        }
    }
}
