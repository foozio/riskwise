<?php

namespace Tests\Feature;

use App\Models\IsoControl;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IsoControlTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test that an ISO control can be created.
     *
     * @return void
     */
    public function test_iso_control_can_be_created()
    {
        $user = User::factory()->create();
        
        $response = $this->actingAs($user)->post('/admin/iso-controls', [
            'clause' => '7.5.1',
            'control_objective' => 'Documented information',
            'description' => 'The organization shall document information required by the ISMS and by this document',
            'category' => 'Documentation',
        ]);

        $this->assertDatabaseHas('iso_controls', [
            'clause' => '7.5.1',
        ]);
    }

    /**
     * Test that ISO controls can be listed.
     *
     * @return void
     */
    public function test_iso_controls_can_be_listed()
    {
        $user = User::factory()->create();
        IsoControl::factory()->count(3)->create();

        $response = $this->actingAs($user)->get('/admin/iso-controls');

        $response->assertStatus(200);
    }
}