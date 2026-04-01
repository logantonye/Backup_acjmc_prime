<?php

namespace Database\Factories;

use App\Models\Offence;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Offence>
 */
class OffenceFactory extends Factory
{
    protected $model = Offence::class;

    public function definition(): array
    {
        return [
            'name' => fake()->unique()->randomElement([
                'Theft',
                'Robbery',
                'Assault',
                'Fraud',
                'Drug Trafficking',
                'Murder',
                'Kidnapping',
                'Arson',
                'Extortion',
                'Forgery',
                'Burglary',
                'Manslaughter',
            ]),
            'section' => fake()->numerify('Section ###'),
        ];
    }
}
