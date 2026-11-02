<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Support\CheckoutDestination;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    public function create(): View
    {
        return view('auth.login', ['adminOnly' => false]);
    }

    public function createAdmin(): View
    {
        return view('auth.login', ['adminOnly' => true]);
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        return $this->signedIn($request);
    }

    public function storeAdmin(LoginRequest $request): RedirectResponse
    {
        $request->authenticate(adminOnly: true);

        return $this->signedIn($request);
    }

    private function signedIn(LoginRequest $request): RedirectResponse
    {
        $request->session()->regenerate();

        return to_route(CheckoutDestination::consume($request->user(), $request->session()));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('status', 'You have been signed out.');
    }
}
