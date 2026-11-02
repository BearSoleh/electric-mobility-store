<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Contracts\Session\Session;
use Illuminate\Http\Request;

final class CheckoutDestination
{
    public static function remember(Request $request): void
    {
        if ($request->routeIs('checkout.index', 'checkout.store')) {
            $request->session()->put('checkout_after_auth', true);
        }
    }

    public static function consume(User $user, Session $session): string
    {
        $checkout = $session->pull('checkout_after_auth') === true;
        $session->forget('url.intended');

        return $user->isAdmin() ? 'admin.dashboard' : ($user->role === 'customer' && $checkout ? 'checkout.index' : 'account');
    }
}
