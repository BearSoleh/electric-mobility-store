<?php

namespace App\Queries;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Builder;

class CatalogQuery
{
    public function products(array $filters, ?Category $category = null): Builder
    {
        $query = Product::visible()->with('category');
        if ($category) {
            $query->where('category_id', $category->id);
        }
        if (($filters['category'] ?? '') !== '') {
            $query->whereHas('category', fn (Builder $parent) => $parent->where('slug', $filters['category']));
        }
        if (($filters['q'] ?? '') !== '') {
            $term = '%'.addcslashes($filters['q'], '%_\\').'%';
            $query->where(fn (Builder $search) => $search->where('name', 'like', $term)->orWhere('brand', 'like', $term)->orWhere('sku', 'like', $term));
        }

        return match ($filters['sort'] ?? 'newest') {
            'price_asc' => $query->orderBy('price')->orderBy('id'),'price_desc' => $query->orderByDesc('price')->orderBy('id'),default => $query->latest('created_at')->latest('id')
        };
    }
}
