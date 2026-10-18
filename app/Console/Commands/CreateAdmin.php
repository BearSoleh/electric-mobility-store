<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Rules\PasswordByteLimit;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CreateAdmin extends Command
{
    protected $signature = 'app:create-admin';

    protected $description = 'Interactively create an administrator without exposing a password or promoting an existing account';

    public function handle(): int
    {
        $details = [
            'name' => trim((string) $this->ask('Administrator name')),
            'email' => Str::lower(trim((string) $this->ask('Administrator email'))),
            'password' => $this->secret('Password (minimum 8 characters)', false),
            'password_confirmation' => $this->secret('Confirm password', false),
        ];
        $validator = Validator::make($details, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique(User::class)],
            'password' => ['required', 'string', 'min:8', new PasswordByteLimit, 'confirmed'],
        ]);
        if ($validator->fails()) {
            foreach ($validator->errors()->all() as $message) {
                $this->error($message);
            }

            return self::FAILURE;
        }

        try {
            DB::transaction(function () use ($details): void {
                $user = User::create(['name' => $details['name'], 'email' => $details['email'], 'password' => $details['password']]);
                $user->forceFill(['role' => 'admin'])->save();
            });
        } catch (QueryException $exception) {
            if ((string) $exception->getCode() !== '23000') {
                throw $exception;
            }
            $this->error('An account already exists with that email. Nothing was changed.');

            return self::FAILURE;
        }

        $this->info('Administrator created. Sign in at /admin/login.');

        return self::SUCCESS;
    }
}
