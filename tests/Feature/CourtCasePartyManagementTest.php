<?php

use App\Livewire\App\CourtCases\Create as CourtCaseCreate;
use App\Livewire\App\CourtCases\Detail as CourtCaseDetail;
use App\Models\BailStatus;
use App\Models\CaseStatus;
use App\Models\CourtCase;
use App\Models\CourtCaseCategory;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\PartyCategory;
use App\Models\Profiles\Efcc;
use App\Models\Profiles\HighCourt;
use App\Models\Profiles\TacticalDivision;
use App\Models\Quarter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function bootstrapCourtCaseDependencies(): void
{
    PartyCategory::query()->create(['name' => 'Prosecutor']);
    PartyCategory::query()->create(['name' => 'Defendant']);
    PartyCategory::query()->create(['name' => 'Complainant']);
    PartyCategory::query()->create(['name' => 'Nominal Complainant']);

    BailStatus::query()->create(['name' => 'Bail Granted']);
    CaseStatus::query()->create(['name' => 'Hearing']);
    Quarter::query()->create(['name' => 'First Quarter']);
    DetentionCenter::query()->create(['name' => 'Central Facility']);
    CourtCaseCategory::query()->create(['name' => 'High Court Case']);
}

it('adds complainant agencies through the dropdown for court cases', function () {
    bootstrapCourtCaseDependencies();

    Permission::firstOrCreate(['name' => 'create court case']);

    $efccOffice = Efcc::create([
        'name' => 'EFCC Abuja',
        'phone' => '08020000000',
        'id_number' => 'EFCC-ABJ',
        'location' => 'Abuja',
    ]);

    $highCourt = HighCourt::create([
        'name' => 'High Court One',
        'phone' => '08077770000',
        'id_number' => 'HC-001',
        'location' => 'Abuja',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $highCourt->id,
        'profileable_type' => HighCourt::class,
    ]);

    $user->givePermissionTo('create court case');

    actingAs($user);

    $selectionKey = base64_encode(Efcc::class . '|' . $efccOffice->id);

    $component = Livewire::test(CourtCaseCreate::class)
        ->set('selectedAgencyKey', $selectionKey)
        ->call('addAgencyComplainant');

    $agencies = $component->get('agencyParties');

    expect($agencies)->toBeArray()
        ->and(count($agencies))->toBe(1);

    $partyId = array_key_first($agencies);

    expect($partyId)->not->toBeNull()
        ->and(Party::find($partyId))->not->toBeNull();
});

it('links prosecuting divisions for court cases', function () {
    bootstrapCourtCaseDependencies();

    Permission::firstOrCreate(['name' => 'create court case']);

    $tacticalDivision = TacticalDivision::create([
        'name' => 'Rapid Response Squad',
        'phone' => '08033334444',
        'id_number' => 'RRS-01',
        'location' => 'Lagos',
    ]);

    $highCourt = HighCourt::create([
        'name' => 'High Court Two',
        'phone' => '08011112222',
        'id_number' => 'HC-002',
        'location' => 'Lagos',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $highCourt->id,
        'profileable_type' => HighCourt::class,
    ]);

    $user->givePermissionTo('create court case');

    actingAs($user);

    $selectionKey = base64_encode(TacticalDivision::class . '|' . $tacticalDivision->id);

    $component = Livewire::test(CourtCaseCreate::class)
        ->set('prosecutingAgencySelection', $selectionKey)
        ->call('addProsecutingAgency');

    $linkedDivisions = $component->get('prosecutingAgencyParties');

    expect($linkedDivisions)->toBeArray()
        ->and($linkedDivisions)->not->toBeEmpty();

    $firstDivision = reset($linkedDivisions);

    expect($firstDivision['division'] ?? null)->toBe('Rapid Response Squad');
});

it('builds the court case title from complainants and defendants', function () {
    bootstrapCourtCaseDependencies();

    Permission::firstOrCreate(['name' => 'view court cases']);

    $highCourt = HighCourt::create([
        'name' => 'High Court Three',
        'phone' => '08044445555',
        'id_number' => 'HC-003',
        'location' => 'Port Harcourt',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $highCourt->id,
        'profileable_type' => HighCourt::class,
    ]);

    $user->givePermissionTo('view court cases');

    actingAs($user);

    $courtCase = CourtCase::create([
        'caseable_id' => $highCourt->id,
        'caseable_type' => HighCourt::class,
        'detention_center_id' => DetentionCenter::first()->id,
        'quarter_id' => Quarter::first()->id,
        'bail_status_id' => BailStatus::first()->id,
        'case_status_id' => CaseStatus::first()->id,
        'court_case_category_id' => CourtCaseCategory::first()->id,
        'judge_name' => 'Justice Ibrahim',
        'judicial_division' => 'Port Harcourt',
        'court_name' => 'High Court 3',
        'court_number' => 'HC-003',
        'charge_number' => 'HC/003/25',
        'sections_of_law' => json_encode(['Section 10']),
        'filled_at' => now(),
        'assigned_at' => now(),
        'arraigned_at' => now(),
    ]);

    $prosecutorCategoryId = PartyCategory::where('name', 'Prosecutor')->value('id');
    $defendantCategoryId = PartyCategory::where('name', 'Defendant')->value('id');

    $agency = $highCourt->parties()->create([
        'party_category_id' => $prosecutorCategoryId,
        'prosecutor' => 'Department of State Services',
    ]);

    $defendant = $highCourt->parties()->create([
        'party_category_id' => $defendantCategoryId,
        'fname' => 'Ade',
        'lname' => 'Okon',
        'gender' => 'Male',
    ]);

    $courtCase->parties()->attach([$agency->id, $defendant->id]);

    $component = Livewire::test(CourtCaseDetail::class, ['id' => $courtCase->id]);

    expect($component->get('caseTitle'))
        ->toBe('Department of State Services Vs. Ade Okon');
});

it('falls back to the nominal complainant label for court cases without parties', function () {
    bootstrapCourtCaseDependencies();

    Permission::firstOrCreate(['name' => 'view court cases']);

    $highCourt = HighCourt::create([
        'name' => 'High Court Four',
        'phone' => '08099991111',
        'id_number' => 'HC-004',
        'location' => 'Kaduna',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $highCourt->id,
        'profileable_type' => HighCourt::class,
    ]);

    $user->givePermissionTo('view court cases');

    actingAs($user);

    $courtCase = CourtCase::create([
        'caseable_id' => $highCourt->id,
        'caseable_type' => HighCourt::class,
        'detention_center_id' => DetentionCenter::first()->id,
        'quarter_id' => Quarter::first()->id,
        'bail_status_id' => BailStatus::first()->id,
        'case_status_id' => CaseStatus::first()->id,
        'court_case_category_id' => CourtCaseCategory::first()->id,
        'judge_name' => 'Justice Musa',
        'judicial_division' => 'Kaduna',
        'court_name' => 'High Court 4',
        'court_number' => 'HC-004',
        'charge_number' => 'HC/004/25',
        'sections_of_law' => json_encode(['Section 11']),
        'filled_at' => now(),
        'assigned_at' => now(),
        'arraigned_at' => now(),
    ]);

    $component = Livewire::test(CourtCaseDetail::class, ['id' => $courtCase->id]);

    expect($component->get('caseTitle'))
        ->toBe('Nominal Complainant Vs. Defendants');
});
