<?php

namespace App\Http\Requests\Admin;

use App\Models\Product;
use App\Support\Money;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        $slug = $this->input('slug');
        $sku = $this->input('sku');
        $this->merge(['name' => is_string($name) ? trim($name) : $name, 'slug' => is_string($slug) && trim($slug) !== '' ? Str::lower(trim($slug)) : ($this->isMethod('post') && is_string($name) ? Str::slug($name) : $slug), 'sku' => is_string($sku) ? (trim($sku) === '' ? null : Str::upper(trim($sku))) : $sku, 'is_active' => $this->input('is_active', false), 'is_featured' => $this->input('is_featured', false), 'sale_status' => $this->input('sale_status', 'standard')]);
    }

    public function rules(): array
    {
        $product = $this->route('product');
        $measurement = ['nullable', 'numeric', 'decimal:0,2', 'between:0.01,99999.99'];
        $image = ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048', 'dimensions:min_width=1,min_height=1,max_width=6000,max_height=6000'];

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'], 'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', Rule::unique(Product::class)->ignore($product)],
            'sku' => ['nullable', 'string', 'max:64', Rule::unique(Product::class)->ignore($product)], 'brand' => ['nullable', 'string', 'max:100'],
            'short_description' => ['nullable', 'string', 'max:300'], 'description' => ['required', 'string', 'max:10000'],
            'motor_w' => ['nullable', 'integer', 'between:1,9999999'],
            'max_range_km' => $measurement,
            'battery_v' => $measurement,
            'battery_ah' => $measurement,
            'price' => ['required', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/D'], 'compare_at_price' => ['nullable', 'regex:/^\d{1,7}(?:\.\d{1,2})?$/D'],
            'stock_quantity' => ['required', 'integer', 'min:0', 'max:1000000'], 'sale_status' => ['required', Rule::in(['standard'])],
            'is_active' => ['required', 'boolean'], 'is_featured' => ['required', 'boolean'], 'main_image' => ['nullable', ...$image],
            'gallery' => ['nullable', 'array', 'max:2'], 'gallery.*' => $image, 'remove_gallery' => ['nullable', 'array', 'max:2'],
            'remove_gallery.*' => ['integer', 'distinct', Rule::exists('product_images', 'id')->where('product_id', $product?->id ?? 0)],
        ];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($this->boolean('is_active') && str_starts_with((string) $this->route('product')?->demo_key, 'canva-') && ! $validator->errors()->has('price') && Money::toMinorUnits((string) $this->input('price')) === 0) {
                $validator->errors()->add('price', 'Enter a confirmed price before publishing this draft.');
            }
            if (! $validator->errors()->has('price') && ! $validator->errors()->has('compare_at_price') && $this->filled('compare_at_price') && Money::toMinorUnits((string) $this->input('compare_at_price')) <= Money::toMinorUnits((string) $this->input('price'))) {
                $validator->errors()->add('compare_at_price', 'The compare-at price must be greater than the price.');
            }
        }];
    }
}
