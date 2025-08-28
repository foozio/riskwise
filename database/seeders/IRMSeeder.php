<?php

namespace Database\Seeders;

use App\Models\ComplianceFramework;
use App\Models\ComplianceRequirement;
use App\Models\IsoControl;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class IRMSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default tenant
        $tenant = Tenant::create([
            'name' => 'Default Organization',
            'domain' => 'default.local',
            'database' => 'riskwise_default',
            'active' => true,
        ]);

        // Create admin user
        $admin = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create manager user
        $manager = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Manager User',
            'email' => 'manager@example.com',
            'password' => Hash::make('password'),
            'role' => 'manager',
        ]);

        // Create regular user
        $user = User::create([
            'tenant_id' => $tenant->id,
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Create sample compliance frameworks
        $iso27001 = ComplianceFramework::create([
            'tenant_id' => $tenant->id,
            'name' => 'ISO/IEC 27001:2013',
            'abbreviation' => 'ISO 27001',
            'description' => 'Information security management systems',
            'version' => '2013',
            'active' => true,
        ]);

        // Create sample compliance requirements
        ComplianceRequirement::create([
            'framework_id' => $iso27001->id,
            'clause' => 'A.5.1',
            'title' => 'Information security policies',
            'description' => 'Information security policy and topic-specific policies shall be defined, approved by management, published, communicated to and acknowledged by relevant personnel and relevant interested parties, and reviewed at planned intervals and if significant changes occur.',
            'frequency' => 'annual',
        ]);

        ComplianceRequirement::create([
            'framework_id' => $iso27001->id,
            'clause' => 'A.6.1',
            'title' => 'Internal organization',
            'description' => 'Information security roles and responsibilities shall be defined and allocated according to the organization\'s needs.',
            'frequency' => 'annual',
        ]);

        // Create sample ISO controls
        IsoControl::create([
            'tenant_id' => $tenant->id,
            'clause' => 'A.5.1',
            'title' => 'Information security policies',
            'description' => 'Information security policy and topic-specific policies shall be defined, approved by management, published, communicated to and acknowledged by relevant personnel and relevant interested parties, and reviewed at planned intervals and if significant changes occur.',
            'control_type' => 'preventive',
            'implementation_status' => 'implemented',
            'effectiveness_rating' => 4,
        ]);

        IsoControl::create([
            'tenant_id' => $tenant->id,
            'clause' => 'A.6.1',
            'title' => 'Internal organization',
            'description' => 'Information security roles and responsibilities shall be defined and allocated according to the organization\'s needs.',
            'control_type' => 'preventive',
            'implementation_status' => 'operational',
            'effectiveness_rating' => 5,
        ]);
    }
}