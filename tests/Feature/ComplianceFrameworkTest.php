<?php

namespace Tests\Feature;

use App\Models\ComplianceFramework;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ComplianceFrameworkTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a compliance framework can be created.
     *
     * @return void
     */
    public function test_compliance_framework_can_be_created()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/admin/compliance-frameworks', [
            'name' => 'GDPR',
            'description' => 'General Data Protection Regulation',
            'jurisdiction' => 'European Union',
        ]);

        $this->assertDatabaseHas('compliance_frameworks', [
            'name' => 'GDPR',
        ]);
    }

    /**
     * Test that compliance frameworks can be listed.
     *
     * @return void
     */
    public function test_compliance_frameworks_can_be_listed()
    {
        $user = User::factory()->create();
        ComplianceFramework::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/compliance-frameworks');

        $response->assertStatus(200);
    }
}