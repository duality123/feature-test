<?php

namespace App\Providers;
use App\Models\Sanctum\PersonalAccessToken;
use Laravel\Sanctum\Sanctum;
use Illuminate\Support\ServiceProvider;

use App\Services\SupplierService;
use App\Services\Contracts\SupplierServiceInterface;
use App\Services\CltLayupService;
use App\Services\Contracts\CltLayupServiceInterface;
use App\Services\CltLayerService;
use App\Services\Contracts\CltLayerServiceInterface;
use App\Services\LoginService;
use Illuminate\Support\Facades\Gate;
use App\Services\Contracts\LoginServiceInterface;
class AppServiceProvider extends ServiceProvider
{
    
    public function register(): void
    {
        // Supplier
        $this->app->bind(
            SupplierServiceInterface::class,
            SupplierService::class
        );

        $this->app->bind(
            LoginServiceInterface::class,
            LoginService::class
        );
        // Layup
        $this->app->bind(
            CltLayupServiceInterface::class,
            CltLayupService::class
        );

        // CLT Layer
        $this->app->bind(
            CltLayerServiceInterface::class,
            CltLayerService::class
        );
    }

    public function boot(): void
    {
        Gate::define('access-admin', function ($user) {
            return $user->is_admin === true;
        });
        Sanctum::usePersonalAccessTokenModel(PersonalAccessToken::class);
    }
}


