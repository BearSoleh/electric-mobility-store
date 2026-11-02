<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['customer', 'admin'], true);
    }

    public function view(User $user, Order $order): Response
    {
        return $user->isAdmin() || ($user->role === 'customer' && $user->id === $order->user_id) ? Response::allow() : Response::denyAsNotFound();
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isAdmin();
    }
}
