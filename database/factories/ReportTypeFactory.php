<?php

namespace Database\Factories;

use App\Models\ReportType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReportType>
 */
class ReportTypeFactory extends Factory
{
    protected $model = ReportType::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Monthly',
                'Quarterly',
                'Annual',
                'Incident',
                'Crime Statistics',
                'Operational',
                'Intelligence',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}
