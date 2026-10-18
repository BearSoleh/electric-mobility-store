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
        return view('home', ['categories' => Category::where('is_active', true)->orderBy('id')->get(), 'featured' => Product::visible()->with('category')->where('is_featured', true)->latest('id')->limit(4)->get()]);
    }
}
