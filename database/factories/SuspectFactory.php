<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Suspect>
 */
class SuspectFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'profile_type' => \App\Models\Police::class,
            'profile_id' => 1, // Use existing police record
            'suspect_status_id' => 1, // Use existing status
            'fname' => fake()->firstName(),
            'mname' => fake()->firstName(),
            'lname' => fake()->lastName(),
            'phone' => fake()->phoneNumber(),
            'state' => fake()->state(),
            'lga' => fake()->city(),
            'gender' => fake()->randomElement(['male', 'female']),
            'nationality' => 'Nigerian',
            'location_of_arrest' => fake()->address(),
            'dob' => fake()->dateTimeBetween('-50 years', '-18 years'),
            'search_warrant' => fake()->boolean(),
            'arrest_warrant' => fake()->boolean(),
            'occupation' => fake()->jobTitle(),
            'arrested_at' => fake()->dateTimeThisYear(),
            'religion' => fake()->randomElement(['Christianity', 'Islam', 'Traditional']),
            'tribe' => fake()->randomElement(['Igbo', 'Hausa', 'Yoruba']),
            'arrest_officer' => fake()->name(),
        ];
    }
}
