<?php

namespace App\Services;

use App\Models\Tenant;
use Illuminate\Support\Facades\DB;

class TenantService
{
    /**
     * Switch the database connection to the tenant's database.
     *
     * @param Tenant $tenant
     * @return void
     */
    public function switchToTenantDatabase(Tenant $tenant): void
    {
        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::disconnect('tenant');
        
        config(['database.connections.tenant.database' => $tenant->database]);
        DB::setDefaultConnection('tenant');
    }
    
    /**
     * Switch back to the central database.
     *
     * @return void
     */
    public function switchToCentralDatabase(): void
    {
        DB::setDefaultConnection('mysql');
    }
    
    /**
     * Create a new tenant database.
     *
     * @param Tenant $tenant
     * @return void
     */
    public function createTenantDatabase(Tenant $tenant): void
    {
        // This would typically involve creating a new database
        // For simplicity, we're just setting up the connection config
        config(['database.connections.tenant.database' => $tenant->database]);
    }
}