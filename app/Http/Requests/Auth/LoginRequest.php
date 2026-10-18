<?php

namespace App\Http\Requests\Auth;

use App\Rules\PasswordByteLimit;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('email'))) {
            $this->merge(['email' => Str::lower(trim($this->input('email')))]);
        }
    }

    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', new PasswordByteLimit],
            'remember' => ['sometimes', 'boolean'],
        ];
    }

    public function authenticate(bool $adminOnly = false): void
    {
        $key = 'sign-in:'.hash('sha256', $this->string('email')->toString().'|'.$this->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            event(new Lockout($this));
            throw ValidationException::withMessages([
                'email' => 'Too many sign-in attempts. Please try again in '.RateLimiter::availableIn($key).' seconds.',
            ]);
        }

        $credentials = $this->only('email', 'password');
        if ($adminOnly) {
            $credentials['role'] = 'admin';
        }

        if (! Auth::attempt($credentials, $this->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email' => 'These sign-in details could not be verified.']);
        }

        RateLimiter::clear($key);
    }
}
