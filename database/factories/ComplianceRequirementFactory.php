<?php

namespace Database\Factories;

use App\Models\ComplianceFramework;
use App\Models\ComplianceRequirement;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ComplianceRequirement>
 */
class ComplianceRequirementFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ComplianceRequirement::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'framework_id' => ComplianceFramework::factory(),
            'clause' => $this->faker->bothify('A.#.#'),
            'title' => $this->faker->sentence(),
            'description' => $this->faker->paragraph(),
            'frequency' => $this->faker->randomElement(['annual', 'semi-annual', 'quarterly', 'monthly']),
        ];
    }
}