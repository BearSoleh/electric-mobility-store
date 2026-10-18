<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class CatalogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('q'))) {
            $this->merge(['q' => trim($this->input('q'))]);
        }
    }

    public function rules(): array
    {
        return ['q' => ['nullable', 'string', 'max:100'], 'category' => ['nullable', 'string', Rule::exists('categories', 'slug')->where('is_active', true)], 'sort' => ['nullable', 'string', Rule::in(['newest', 'price_asc', 'price_desc'])], 'page' => ['nullable', 'integer', 'min:1']];
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(redirect($this->url())->withErrors($validator));
    }
}
