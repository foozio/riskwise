<?php

namespace Tests\Feature;

use App\Models\BusinessImpact;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessImpactTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a business impact can be created.
     *
     * @return void
     */
    public function test_business_impact_can_be_created()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/admin/business-impacts', [
            'process' => 'Customer Database',
            'rto' => '4 hours',
            'rpo' => '1 hour',
            'criticality' => 'High',
            'financial_impact' => 'High',
        ]);

        $this->assertDatabaseHas('business_impacts', [
            'process' => 'Customer Database',
        ]);
    }

    /**
     * Test that business impacts can be listed.
     *
     * @return void
     */
    public function test_business_impacts_can_be_listed()
    {
        $user = User::factory()->create();
        BusinessImpact::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/business-impacts');

        $response->assertStatus(200);
    }
}