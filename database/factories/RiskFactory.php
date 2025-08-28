<?php

namespace Database\Factories;

use App\Models\Risk;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Risk>
 */
class RiskFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Risk::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'category' => $this->faker->randomElement(['Operational', 'Financial', 'Strategic', 'Compliance', 'Security']),
            'likelihood' => $this->faker->numberBetween(1, 5),
            'impact' => $this->faker->numberBetween(1, 5),
            'status' => $this->faker->randomElement(['identified', 'assessed', 'treated', 'monitored', 'closed']),
            'treatment_option' => $this->faker->randomElement(['mitigate', 'accept', 'transfer', 'avoid']),
            'treatment_plan' => $this->faker->paragraph(),
            'review_date' => $this->faker->dateTimeBetween('+1 month', '+1 year'),
        ];
    }
}