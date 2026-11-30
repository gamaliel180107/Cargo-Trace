<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Shipment;
use App\Models\ShipmentException;
use App\Policies\ShipmentPolicy;
use App\Policies\ExceptionPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Shipment::class => ShipmentPolicy::class,
        ShipmentException::class => ExceptionPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // RBAC Gates
        Gate::define('admin-only', fn ($user) => $user->isAdmin());
        Gate::define('operator-access', fn ($user) => $user->isAdmin() || $user->isOperator());
        Gate::define('view-audit-logs', fn ($user) => $user->isAdmin());
    }
}
