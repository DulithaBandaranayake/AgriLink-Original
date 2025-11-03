<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    /**
     * Determine if the given product can be updated by the user.
     */
    public function update(User $user, Product $product): bool
    {
        // Allow owners and admins
        if ($user->id === $product->user_id) {
            return true;
        }

        return isset($user->role) && $user->role === 'admin';
    }

    /**
     * Determine if the given product can be deleted by the user.
     */
    public function delete(User $user, Product $product): bool
    {
        return $this->update($user, $product);
    }
}
