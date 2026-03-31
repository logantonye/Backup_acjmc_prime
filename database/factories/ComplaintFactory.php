<?php

namespace Database\Factories;

use App\Models\Complaint;
use App\Models\ComplaintStatus;
use App\Models\Profiles\Police;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Complaint>
 */
class ComplaintFactory extends Factory
{
    protected $model = Complaint::class;

    public function definition(): array
    {
        $police = Police::factory()->create();
        $status = ComplaintStatus::firstOrCreate(['name' => 'Open']);

        return [
            'complaint_type' => Police::class,
            'complaint_id' => $police->id,
            'creator_type' => Police::class,
            'creator_id' => $police->id,
            'complaint_status_id' => $status->id,
            'crime_number' => fake()->unique()->numerify('CR#####'),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'location' => fake()->city(),
            'incident_at' => fake()->dateTimeThisYear(),
            'complaint_at' => fake()->dateTimeThisYear(),
        ];
    }
}
