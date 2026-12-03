<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class OrderPolicy
{
    use HandlesAuthorization;

    public function view(User $user, Order $order): bool
    {
        if ($user->isStaff()) {
            return true;
        }
        return (int) $order->user_id === (int) $user->id;
    }

    public function updateStatus(User $user, Order $order): bool
    {
        return $user->isStaff();
    }

    public function archive(User $user, Order $order): bool
    {
        return $user->isOwner();
    }
}
