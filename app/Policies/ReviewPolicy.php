<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class ReviewPolicy
{
    public function create(User $user, Order $order): bool
    {
        return $order->buyer_id === $user->id && $order->review === null;
    }
}
