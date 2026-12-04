<?php

namespace App\Policies;

use App\Models\Producto;
use App\Models\User;

class ProductoPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'vendedor', 'cliente'], true);
    }

    public function view(User $user, Producto $producto): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->isVendedor();
    }

    public function update(User $user, Producto $producto): bool
    {
        return $user->isVendedor();
    }

    public function delete(User $user, Producto $producto): bool
    {
        return false;
    }
}
