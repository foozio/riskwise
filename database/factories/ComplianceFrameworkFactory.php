<?php

namespace Database\Factories;

use App\Models\ComplianceFramework;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ComplianceFramework>
 */
class ComplianceFrameworkFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = ComplianceFramework::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'name' => $this->faker->randomElement(['ISO/IEC 27001:2013', 'GDPR', 'HIPAA', 'SOX', 'PCI DSS']),
            'abbreviation' => $this->faker->lexify('???'),
            'description' => $this->faker->paragraph(),
            'version' => $this->faker->randomElement(['2013', '2016', '2018', '2020']),
            'effective_date' => $this->faker->dateTimeBetween('-2 years', 'now'),
            'expiry_date' => $this->faker->dateTimeBetween('+1 year', '+3 years'),
            'active' => true,
        ];
    }
}