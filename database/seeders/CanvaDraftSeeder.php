<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CanvaDraftSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            foreach ([
                ['canva-m2-pro', 'JIMOVE M2 Pro', 'bicycle', 'A folding stem and removable battery make storage easier. Range is about 40 km on throttle or 60 km with pedal assist.'],
                ['canva-mc', 'JIMOVE MC', 'bicycle', 'A compact folding e-bike with front suspension. Range is about 40 km on throttle or 60 km with pedal assist.'],
                ['canva-zero9', 'ZERO 9 Lite', 'scooter', 'A folding scooter with NFC unlocking, three speed modes and LED deck lights.'],
            ] as [$key,$name,$category,$description]) {
                $slug = Str::slug($name);
                if (Product::withTrashed()->where('demo_key', $key)->orWhere('slug', $slug)->exists()) {
                    continue;
                }
                $bike = $category === 'bicycle';
                (new Product)->forceFill([
                    'category_id' => Category::where('demo_key', $category)->firstOrFail()->id,
                    'name' => $name, 'brand' => Str::before($name, ' '), 'slug' => $slug, 'sku' => strtoupper($slug), 'demo_key' => $key,
                    'is_active' => false, 'stock_quantity' => 0, 'price' => 0, 'is_demo' => true,
                    'description' => $description, 'short_description' => $description,
                    'motor_w' => 350, 'max_range_km' => $bike ? 60 : 40, 'battery_v' => $bike ? 48 : 36, 'battery_ah' => $bike ? 10 : 10.4,
                ])->save();
            }
        });
    }
}
