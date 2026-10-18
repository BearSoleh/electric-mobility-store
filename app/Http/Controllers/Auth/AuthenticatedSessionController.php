<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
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
        // Phase 2 has one protected landing per role; never trust an external or wrong-role intended URL.
        $request->session()->forget('url.intended');

        return to_route($request->user()->isAdmin() ? 'admin.dashboard' : 'account');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with('status', 'You have been signed out.');
    }
}
