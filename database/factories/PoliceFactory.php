<?php

namespace Database\Factories;

use App\Models\Profiles\Police;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Profiles\Police>
 */
class PoliceFactory extends Factory
{
    protected $model = Police::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->firstName().' '.fake()->lastName(),
            'phone' => fake()->phoneNumber(),
            'id_number' => fake()->unique()->numerify('P########'),
            'location' => fake()->city(),
        ];
    }
}
