<?php

namespace Database\Factories;

use App\Models\BusinessImpact;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BusinessImpact>
 */
class BusinessImpactFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = BusinessImpact::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'process_name' => $this->faker->sentence(3),
            'process_description' => $this->faker->paragraph(),
            'rto_hours' => $this->faker->randomFloat(2, 0, 168), // 0 to 168 hours (1 week)
            'rpo_hours' => $this->faker->randomFloat(2, 0, 24), // 0 to 24 hours
            'financial_impact_per_hour' => $this->faker->randomFloat(2, 100, 10000),
            'priority' => $this->faker->numberBetween(1, 5),
            'critical_resources' => $this->faker->words(3, true),
            'dependencies' => $this->faker->sentence(),
        ];
    }
}