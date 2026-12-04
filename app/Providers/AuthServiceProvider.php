<?php

namespace App\Providers;

use App\Models\Producto;
use App\Models\User;
use App\Policies\ProductoPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Producto::class => ProductoPolicy::class,
    ];

    public function boot(): void
    {
        Gate::define('manage-users', fn (User $user): bool => $user->isAdmin());
    }
}
