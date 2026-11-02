<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;

class CartQuantityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['quantity' => ['required', function ($attribute, $value, $fail): void {
            if ((! is_int($value) && ! is_string($value)) || ! preg_match('/^[1-9][0-9]?$/D', (string) $value)) {
                $fail('Choose a whole quantity from 1 to 99.');
            }
        }]];
    }
}
