<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UpdateNameController
{
    public function __invoke(Request $request): RedirectResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:255']]);
        $request->user()->update(['name' => $data['name']]);

        return to_route('account')->with('status', 'Your name has been updated.');
    }
}
