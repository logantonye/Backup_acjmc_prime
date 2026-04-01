<?php

namespace Database\Factories;

use App\Models\Profiles\Police;
use App\Models\Suspect;
use App\Models\SuspectStatus;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Suspect>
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
            'profile_type' => Police::class,
            'profile_id' => Police::factory()->create()->id,
            'creator_type' => Police::class,
            'creator_id' => Police::factory()->create()->id,
            'suspect_status_id' => SuspectStatus::firstOrCreate(['name' => 'Detained'])->id,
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
