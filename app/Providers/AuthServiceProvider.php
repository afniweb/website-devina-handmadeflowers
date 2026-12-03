<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\User;
use App\Policies\OrderPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Order::class => OrderPolicy::class,
    ];

    public function boot()
    {
        $this->registerPolicies();

        Gate::define('access-admin', fn (User $user) => $user->isStaff());
        Gate::define('access-owner', fn (User $user) => $user->isOwner());
        Gate::define('manage-staff', fn (User $user) => $user->isOwner());
        Gate::define('manage-whatsapp', fn (User $user) => $user->isOwner());
        Gate::define('view-financial-analytics', fn (User $user) => $user->isOwner());
        Gate::define('export-reports', fn (User $user) => $user->isOwner());
    }
}
