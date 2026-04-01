<?php

use App\Livewire\App\ReportsReport;
use App\Models\Complaint;
use App\Models\Offence;
use App\Models\Profiles\Police;
use App\Models\Report;
use App\Models\Suspect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

uses(RefreshDatabase::class);

/**
 * Build a full Report → Suspects → Complaints → Offences chain,
 * attached to $recipientUser and attributed to $policeProfile.
 */
function buildReportWithOffences(User $recipientUser, Police $policeProfile, array $offenceNames): Report
{
    auth()->login($recipientUser);
    $report = Report::factory()
        ->forModel(Police::class, $policeProfile->id)
        ->withinRange('2025-01-01', '2025-01-31')
        ->create(['recipient_id' => $recipientUser->id]);

    foreach ($offenceNames as $offenceName) {
        $offence = Offence::firstOrCreate(['name' => $offenceName], ['section' => 'Section 1']);
        $complaint = Complaint::factory()->create();
        $complaint->offences()->attach($offence->id);

        $suspect = Suspect::factory()->create();
        $suspect->complaints()->attach($complaint->id);

        $report->suspects()->attach($suspect->id);
    }

    return $report;
}

it('generates report with correct cross-tabulation data', function () {
    $user = User::factory()->create();
    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $policeA = Police::factory()->create(['name' => 'Alpha Unit']);
    $policeB = Police::factory()->create(['name' => 'Bravo Unit']);

    // Profile map is built from User::where('profileable_type', Police::class)
    User::factory()->create(['profileable_type' => Police::class, 'profileable_id' => $policeA->id]);
    User::factory()->create(['profileable_type' => Police::class, 'profileable_id' => $policeB->id]);

    buildReportWithOffences($user, $policeA, ['Theft', 'Robbery']);
    buildReportWithOffences($user, $policeA, ['Assault']);
    buildReportWithOffences($user, $policeB, ['Theft', 'Fraud']);

    $component = Livewire::actingAs($user)->test(ReportsReport::class)
        ->set('startDate', '2025-01-01')
        ->set('endDate', '2025-01-31')
        ->set('selectedModel', Police::class)
        ->call('generateReport');

    $reportData = $component->get('reportData');
    $offences = $component->get('offences');
    $profiles = $component->get('profiles');

    expect($reportData)->not->toBeEmpty();
    expect($offences)->toContain('Theft');
    expect($offences)->toContain('Robbery');
    expect($offences)->toContain('Assault');
    expect($offences)->toContain('Fraud');
    expect($profiles)->toHaveCount(2);

    expect($reportData['Theft']['Alpha Unit'] ?? 0)->toBe(1);
    expect($reportData['Robbery']['Alpha Unit'] ?? 0)->toBe(1);
    expect($reportData['Assault']['Alpha Unit'] ?? 0)->toBe(1);
    expect($reportData['Theft']['Bravo Unit'] ?? 0)->toBe(1);
    expect($reportData['Fraud']['Bravo Unit'] ?? 0)->toBe(1);
    expect($reportData['Robbery']['Bravo Unit'] ?? 0)->toBe(0);
});

it('chart datasets contain one entry per profile, not a single total', function () {
    $user = User::factory()->create();
    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $policeA = Police::factory()->create(['name' => 'Alpha Unit']);
    $policeB = Police::factory()->create(['name' => 'Bravo Unit']);

    User::factory()->create(['profileable_type' => Police::class, 'profileable_id' => $policeA->id]);
    User::factory()->create(['profileable_type' => Police::class, 'profileable_id' => $policeB->id]);

    buildReportWithOffences($user, $policeA, ['Theft']);
    buildReportWithOffences($user, $policeB, ['Theft']);

    $component = Livewire::actingAs($user)->test(ReportsReport::class)
        ->set('startDate', '2025-01-01')
        ->set('endDate', '2025-01-31')
        ->set('selectedModel', Police::class)
        ->call('generateReport');

    $chartData = $component->get('chartData');
    $datasets = $chartData['datasets'] ?? [];

    // One dataset per profile — not a single aggregated "Total" dataset
    expect($datasets)->toHaveCount(2);

    $labels = array_column($datasets, 'label');
    expect($labels)->not->toContain('Total');
    expect($labels)->toContain('Alpha Unit');
    expect($labels)->toContain('Bravo Unit');

    foreach ($datasets as $dataset) {
        expect($dataset)->toHaveKey('backgroundColor');
        expect($dataset['backgroundColor'])->not->toBeEmpty();
        expect($dataset)->toHaveKey('data');
    }
});

it('returns no data when no reports exist in the queried date range', function () {
    $user = User::factory()->create();
    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $police = Police::factory()->create(['name' => 'Alpha Unit']);
    User::factory()->create(['profileable_type' => Police::class, 'profileable_id' => $police->id]);

    // Report is outside the queried window
    auth()->login($user);
    Report::factory()
        ->forModel(Police::class, $police->id)
        ->withinRange('2024-01-01', '2024-06-30')
        ->create(['recipient_id' => $user->id]);
    auth()->logout();

    $component = Livewire::actingAs($user)->test(ReportsReport::class)
        ->set('startDate', '2025-01-01')
        ->set('endDate', '2025-01-31')
        ->set('selectedModel', Police::class)
        ->call('generateReport');

    expect($component->get('reportData'))->toBeEmpty();
});

it('forbids users without generate reports permission', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test(ReportsReport::class)
        ->assertForbidden();
});
