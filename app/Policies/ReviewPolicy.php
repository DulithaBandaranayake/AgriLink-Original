<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class ReviewPolicy
{
    /**
     * Determine if the given user can create a review for the given order.
     * Buyers can create a review for their own order only after delivery and if a review doesn't already exist.
     */
    public function create(User $user, Order $order): bool
    {
        // Admins may create reviews for testing/support purposes
        if (isset($user->role) && $user->role === 'admin') {
            return true;
        }

        // Only the buyer who placed the order may create a review
        if ($order->buyer_id !== $user->id) {
            return false;
        }

        // Don't allow creating a second review
        if ($order->review) {
            return false;
        }

        // Allow if order has status 'delivered' or a delivered_at timestamp
        if ((($order->status ?? null) === 'delivered') || $order->delivered_at) {
            return true;
        }

        return false;
    }
}
