<?php

namespace Database\Factories;

use App\Models\SuspectStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SuspectStatus>
 */
class SuspectStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['Free', 'Detained', 'Released on Bail', 'Convicted']),
        ];
    }
}
