<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $models = Product::visible()->with('category:id,name')
            ->orderBy('category_id')->orderBy('name')->orderBy('id')
            ->get(['id', 'category_id', 'name', 'slug', 'price', 'stock_quantity',
                'motor_w', 'max_range_km', 'battery_v', 'battery_ah']);

        return view('home', [
            'categories' => $categories,
            'featured' => Product::visible()->with('category')->where('is_featured', true)->latest('id')->limit(4)->get(),
            'models' => $models,
            'comparisonCategories' => $categories->whereIn('id', $models->pluck('category_id')),
        ]);
    }
}
