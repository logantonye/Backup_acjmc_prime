<?php

namespace Database\Factories;

use App\Models\Profiles\Police;
use App\Models\Report;
use App\Models\ReportType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Report>
 */
class ReportFactory extends Factory
{
    protected $model = Report::class;

    public function definition(): array
    {
        return [
            'reportable_type' => Police::class,
            'reportable_id' => fn () => Police::factory()->create()->id,
            'recipient_id' => fn () => User::factory()->create()->id,
            'report_type_id' => fn () => ReportType::factory()->create()->id,
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'started_at' => now()->subMonth(),
            'ended_at' => now(),
            'status' => 'not_opened',
        ];
    }

    /**
     * Pin this report to a specific profile (useful in tests to group reports by a known police unit).
     */
    public function forModel(string $class, int $id): static
    {
        return $this->state(fn (array $attributes) => [
            'reportable_type' => $class,
            'reportable_id' => $id,
        ]);
    }

    /**
     * Set started_at / ended_at to a specific range so date-filter queries are deterministic in tests.
     */
    public function withinRange(string $start, string $end): static
    {
        return $this->state(fn (array $attributes) => [
            'started_at' => $start,
            'ended_at' => $end,
        ]);
    }
}
