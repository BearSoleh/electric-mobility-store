<?php

namespace App\Http\Requests\Admin;

use App\Enums\OrderStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return ['expected_status' => ['required', 'string', Rule::enum(OrderStatus::class)], 'status' => ['required', 'string', Rule::enum(OrderStatus::class)], 'confirm_status' => ['accepted']];
    }
}
