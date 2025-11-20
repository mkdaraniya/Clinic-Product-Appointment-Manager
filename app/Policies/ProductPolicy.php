<?php

namespace App\Policies;

use App\Models\Product;
use App\Models\User;

class ProductPolicy
{
    public function viewAny(User $user)
    {
        return true; // both roles can access listing
    }

    public function view(User $user, Product $product)
    {
        if ($user->isAdmin()) return true;
        return $product->user_id === $user->id;
    }

    public function create(User $user)
    {
        return true; // both can create
    }

    public function update(User $user, Product $product)
    {
        if ($user->isAdmin()) return true;
        return $product->user_id === $user->id;
    }

    public function delete(User $user, Product $product)
    {
        if ($user->isAdmin()) return true;
        return $product->user_id === $user->id;
    }
}
