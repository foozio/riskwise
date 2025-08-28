<?php

namespace Tests\Feature;

use App\Models\Risk;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RiskTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that a risk can be created.
     *
     * @return void
     */
    public function test_risk_can_be_created()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/admin/risks', [
            'title' => 'Test Risk',
            'description' => 'This is a test risk',
            'likelihood' => 3,
            'impact' => 4,
        ]);

        $this->assertDatabaseHas('risks', [
            'title' => 'Test Risk',
        ]);
    }

    /**
     * Test that risks can be listed.
     *
     * @return void
     */
    public function test_risks_can_be_listed()
    {
        $user = User::factory()->create();
        Risk::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/risks');

        $response->assertStatus(200);
    }
}