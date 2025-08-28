<?php

namespace Database\Factories;

use App\Models\IsoControl;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\IsoControl>
 */
class IsoControlFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = IsoControl::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'clause' => $this->faker->bothify('A.#.#'),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'control_type' => $this->faker->randomElement(['preventive', 'detective', 'corrective']),
            'implementation_status' => $this->faker->randomElement(['planned', 'implemented', 'operational', 'ineffective']),
            'implementation_evidence' => $this->faker->paragraph(),
            'implementation_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'review_date' => $this->faker->dateTimeBetween('+1 month', '+1 year'),
            'effectiveness_rating' => $this->faker->numberBetween(1, 5),
        ];
    }
}