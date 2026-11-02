<?php

namespace App\Http\Requests\Storefront;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'customer';
    }

    protected function prepareForValidation(): void
    {
        $data = [];
        foreach (['customer_name', 'customer_email', 'phone', 'shipping_address_line_1', 'shipping_address_line_2', 'city', 'state', 'postcode', 'country', 'notes', 'checkout_key'] as $field) {
            $value = $this->input($field);
            $data[$field] = is_string($value) ? trim($value) : $value;
        }
        if (is_string($data['customer_email'])) {
            $data['customer_email'] = strtolower($data['customer_email']);
        }
        if ($data['country'] === null) {
            $data['country'] = 'Malaysia';
        }
        foreach (['notes', 'shipping_address_line_2'] as $field) {
            if ($data[$field] === '') {
                $data[$field] = null;
            }
        }
        $this->merge($data);
    }

    public function rules(): array
    {
        return ['customer_name' => ['required', 'string', 'max:100'], 'customer_email' => ['required', 'string', 'email', 'max:254'], 'phone' => ['required', 'string', 'max:25', function ($attribute, $value, $fail): void {
            if (! is_string($value) || ! preg_match('/^\+?[0-9 ()-]+$/D', $value) || strlen(preg_replace('/\D/', '', $value)) < 7 || strlen(preg_replace('/\D/', '', $value)) > 15) {
                $fail('Use a phone number with 7 to 15 digits.');
            }
        }], 'shipping_address_line_1' => ['required', 'string', 'max:200'], 'shipping_address_line_2' => ['nullable', 'string', 'max:200'], 'city' => ['required', 'string', 'max:100'], 'state' => ['required', 'string', Rule::in(config('commerce.states'))], 'postcode' => ['required', 'string', 'regex:/^[0-9]{5}$/D'], 'country' => ['required', 'string', Rule::in(['Malaysia'])], 'notes' => ['nullable', 'string', 'max:1000'], 'checkout_key' => ['required', 'string', 'uuid'], 'acknowledgement' => ['accepted']];
    }
}
