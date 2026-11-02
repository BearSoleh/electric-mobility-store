<?php

namespace App\Http\Requests\Admin;

class OrderIndexRequest extends \App\Http\Requests\Customer\OrderIndexRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('q'))) {
            $this->merge(['q' => trim($this->input('q'))]);
        }
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), ['q' => ['nullable', 'string', 'max:100']]);
    }
}
