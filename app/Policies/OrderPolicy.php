<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine if the user can view the order (buyer or seller or admin).
     */
    public function view(User $user, Order $order): bool
    {
        if (isset($user->role) && $user->role === 'admin') {
            return true;
        }

        if ($order->buyer_id === $user->id) {
            return true;
        }

        if ($order->product && $order->product->user_id === $user->id) {
            return true;
        }

        return false;
    }

    /**
     * Allow buyer or seller to send messages related to the order.
     */
    public function sendMessage(User $user, Order $order): bool
    {
        return $this->view($user, $order);
    }

    /**
     * Determine if the user can update the order (accept a price) - seller or admin.
     */
    public function update(User $user, Order $order): bool
    {
        if (isset($user->role) && $user->role === 'admin') {
            return true;
        }

        return $order->product && $order->product->user_id === $user->id;
    }

    /**
     * Determine if the user can update status (seller or admin).
     */
    public function updateStatus(User $user, Order $order): bool
    {
        return $this->update($user, $order);
    }
}
