<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CatalogIndexRequest;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\Catalog\ProductWriter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private ProductWriter $writer) {}

    public function index(CatalogIndexRequest $request): View
    {
        Gate::authorize('viewAny', Product::class);
        $filters = $request->validated();
        $query = Product::with('category');
        if ($q = $filters['q'] ?? null) {
            $term = '%'.addcslashes($q, '%_\\').'%';
            $query->where(fn ($search) => $search->where('name', 'like', $term)->orWhere('sku', 'like', $term)->orWhere('brand', 'like', $term));
        }
        if ($filters['category'] ?? null) {
            $query->where('category_id', $filters['category']);
        }
        if (in_array($filters['status'] ?? '', ['active', 'inactive'], true)) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        return view('admin.products.index', ['products' => $query->latest('id')->paginate(15)->withQueryString(), 'categories' => Category::orderBy('name')->get(), 'filters' => $filters]);
    }

    public function create(): View
    {
        Gate::authorize('create', Product::class);

        return view('admin.products.create', ['product' => new Product(['price' => '0.00', 'stock_quantity' => 0, 'is_active' => false, 'is_featured' => false]), 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        Gate::authorize('create', Product::class);
        $product = $this->writer->create($request->validated(), $request->file('main_image'), $request->file('gallery', []));

        return redirect()->route('admin.products.show', $product)->with('status', 'Product created.');
    }

    public function show(Product $product): View
    {
        Gate::authorize('view', $product);

        return view('admin.products.show', ['product' => $product->load('category', 'images')]);
    }

    public function edit(Product $product): View
    {
        Gate::authorize('update', $product);

        return view('admin.products.edit', ['product' => $product->load('images'), 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        Gate::authorize('update', $product);
        $this->writer->update($product, $request->validated(), $request->file('main_image'), $request->file('gallery', []), $request->validated('remove_gallery') ?? []);

        return redirect()->route('admin.products.show', $product)->with('status', 'Product updated.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        Gate::authorize('delete', $product);
        $request->validate(['confirm_archive' => ['accepted']]);
        $this->writer->archive($product);

        return redirect()->route('admin.products.index')->with('status', 'Product archived. Its record and images have been retained.');
    }
}
