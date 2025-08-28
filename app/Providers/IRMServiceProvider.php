<?php

namespace App\Providers;

use App\Services\RiskScoringService;
use App\Services\TenantService;
use Illuminate\Support\ServiceProvider;

class IRMServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(TenantService::class, function ($app) {
            return new TenantService();
        });
        
        $this->app->singleton(RiskScoringService::class, function ($app) {
            return new RiskScoringService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}