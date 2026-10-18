<?php

namespace App\Http\Requests\Admin;

use App\Models\Category;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        $slug = $this->input('slug');
        $this->merge(['name' => is_string($name) ? trim($name) : $name, 'slug' => is_string($slug) && trim($slug) !== '' ? Str::lower(trim($slug)) : ($this->isMethod('post') && is_string($name) ? Str::slug($name) : $slug), 'is_active' => $this->input('is_active', false)]);
    }

    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:100'], 'slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D', Rule::unique(Category::class)->ignore($this->route('category'))], 'description' => ['nullable', 'string', 'max:10000'], 'is_active' => ['required', 'boolean']];
    }
}
