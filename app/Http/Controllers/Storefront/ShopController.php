<?php

namespace App\Http\Controllers\Storefront;

use App\Http\Controllers\Controller;
use App\Http\Requests\Storefront\CatalogRequest;
use App\Models\Category;
use App\Queries\CatalogQuery;
use Illuminate\View\View;

class ShopController extends Controller
{
    public function __construct(private CatalogQuery $catalog) {}

    public function index(CatalogRequest $request): View
    {
        return $this->listing($request, null);
    }

    public function category(CatalogRequest $request, Category $category): View
    {
        abort_unless($category->is_active, 404);

        return $this->listing($request, $category);
    }

    private function listing(CatalogRequest $request, ?Category $category): View
    {
        $filters = $request->validated();
        if ($category) {
            $filters['category'] = $category->slug;
        }

        return view('shop.index', ['products' => $this->catalog->products($filters, $category)->paginate(12)->appends($filters), 'categories' => Category::where('is_active', true)->orderBy('id')->get(), 'filters' => $filters, 'currentCategory' => $category]);
    }
}
