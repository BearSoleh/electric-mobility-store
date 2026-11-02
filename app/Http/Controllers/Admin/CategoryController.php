<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CatalogIndexRequest;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(CatalogIndexRequest $request): View
    {
        Gate::authorize('viewAny', Category::class);
        $filters = $request->validated();
        $query = Category::query()->withCount('products');
        if ($q = $filters['q'] ?? null) {
            $query->where('name', 'like', '%'.addcslashes($q, '%_\\').'%');
        }
        if (in_array($filters['status'] ?? '', ['active', 'inactive'], true)) {
            $query->where('is_active', $filters['status'] === 'active');
        }

        return view('admin.categories.index', ['categories' => $query->latest('id')->paginate(15)->withQueryString(), 'filters' => $filters]);
    }

    public function create(): View
    {
        Gate::authorize('create', Category::class);

        return view('admin.categories.create', ['category' => new Category(['is_active' => true])]);
    }

    public function store(CategoryRequest $request): RedirectResponse
    {
        Gate::authorize('create', Category::class);
        try {
            $category = Category::create($request->validated());
        } catch (QueryException $e) {
            $this->conflict($e);
        }

        return redirect()->route('admin.categories.show', $category)->with('status', 'Category created.');
    }

    public function show(Category $category): View
    {
        Gate::authorize('view', $category);

        return view('admin.categories.show', ['category' => $category, 'productCount' => $category->products()->withTrashed()->count()]);
    }

    public function edit(Category $category): View
    {
        Gate::authorize('update', $category);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category): RedirectResponse
    {
        Gate::authorize('update', $category);
        try {
            $category->update($request->validated());
        } catch (QueryException $e) {
            $this->conflict($e);
        }

        return redirect()->route('admin.categories.show', $category)->with('status', 'Category updated.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        Gate::authorize('delete', $category);
        $request->validate(['confirm_delete' => ['accepted']]);
        if ($category->products()->withTrashed()->exists()) {
            throw ValidationException::withMessages(['category' => 'This category contains products, including archived records. Reassign them before deleting the category.']);
        }
        try {
            $category->delete();
        } catch (QueryException $e) {
            if ((string) $e->getCode() !== '23000') {
                throw $e;
            } throw ValidationException::withMessages(['category' => 'This category now contains products and cannot be deleted.']);
        }

        return redirect()->route('admin.categories.index')->with('status', 'Category deleted.');
    }

    private function conflict(QueryException $e): never
    {
        if ((string) $e->getCode() !== '23000') {
            throw $e;
        } throw ValidationException::withMessages(['slug' => 'That slug is already in use. Choose another slug.']);
    }
}
