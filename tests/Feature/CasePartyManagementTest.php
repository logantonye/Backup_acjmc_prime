<?php

use App\Livewire\App\Case\Create;
use App\Livewire\App\Case\Detail;
use App\Models\BailStatus;
use App\Models\CaseCategory;
use App\Models\Cases;
use App\Models\CaseStatus;
use App\Models\DetentionCenter;
use App\Models\Party;
use App\Models\PartyCategory;
use App\Models\Profiles\Efcc;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\TacticalDivision;
use App\Models\Quarter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function bootstrapCaseDependencies(): void
{
    PartyCategory::query()->create(['name' => 'Prosecutor']);
    PartyCategory::query()->create(['name' => 'Defendant']);
    PartyCategory::query()->create(['name' => 'Complainant']);
    PartyCategory::query()->create(['name' => 'Nominal Complainant']);

    BailStatus::query()->create(['name' => 'Bail Granted']);
    CaseCategory::query()->create(['name' => 'Criminal Case']);
    CaseStatus::query()->create(['name' => 'Hearing']);
    Quarter::query()->create(['name' => 'First Quarter']);
    DetentionCenter::query()->create(['name' => 'Central Facility']);
}

it('adds complainant agencies through the dropdown', function () {
    bootstrapCaseDependencies();

    Permission::firstOrCreate(['name' => 'create case']);

    $efccOffice = Efcc::create([
        'name' => 'EFCC Port Harcourt',
        'phone' => '08012300000',
        'id_number' => 'EFCC-PH',
        'location' => 'Port Harcourt',
    ]);

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Magistrate Court One',
        'phone' => '08012345678',
        'id_number' => 'MC-001',
        'location' => 'Port Harcourt',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $user->givePermissionTo('create case');

    actingAs($user);

    $selectionKey = base64_encode(Efcc::class . '|' . $efccOffice->id);

    $component = Livewire::test(Create::class)
        ->set('selectedAgencyKey', $selectionKey)
        ->call('addAgencyComplainant');

    $agencies = $component->get('agencyParties');

    expect($agencies)->toBeArray()
        ->and(count($agencies))->toBe(1);

    $partyId = array_key_first($agencies);

    expect($partyId)->not->toBeNull()
        ->and(Party::find($partyId))->not->toBeNull();

    $relatedParties = $component->get('parties');

    expect($relatedParties)->toBeArray()
        ->and(count($relatedParties))->toBeGreaterThanOrEqual(1);
});

it('links prosecuting divisions from tactical profiles', function () {
    bootstrapCaseDependencies();

    Permission::firstOrCreate(['name' => 'create case']);

    $tacticalDivision = TacticalDivision::create([
        'name' => 'Anti-Robbery Squad',
        'phone' => '08000000000',
        'id_number' => 'ARS-01',
        'location' => 'Lagos',
    ]);

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Magistrate Court Three',
        'phone' => '08010000000',
        'id_number' => 'MC-003',
        'location' => 'Lagos',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $user->givePermissionTo('create case');

    actingAs($user);

    $selectionKey = base64_encode(TacticalDivision::class . '|' . $tacticalDivision->id);

    $component = Livewire::test(Create::class)
        ->set('prosecutingAgencySelection', $selectionKey)
        ->call('addProsecutingAgency');

    $linkedDivisions = $component->get('prosecutingAgencyParties');

    expect($linkedDivisions)->toBeArray()
        ->and($linkedDivisions)->not->toBeEmpty();

    $firstDivision = reset($linkedDivisions);

    expect($firstDivision['division'] ?? null)->toBe('Anti-Robbery Squad');
});

it('builds the default case title format using complainants and defendants', function () {
    bootstrapCaseDependencies();

    Permission::firstOrCreate(['name' => 'view cases']);

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Magistrate Court Two',
        'phone' => '08099990000',
        'id_number' => 'MC-002',
        'location' => 'Port Harcourt',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $user->givePermissionTo('view cases');

    actingAs($user);

    $case = Cases::create([
        'caseable_id' => $magistrateCourt->id,
        'caseable_type' => MagistrateCourt::class,
        'detention_center_id' => DetentionCenter::first()->id,
        'quarter_id' => Quarter::first()->id,
        'bail_status_id' => BailStatus::first()->id,
        'case_category_id' => CaseCategory::first()->id,
        'case_status_id' => CaseStatus::first()->id,
        'magistrate_name' => 'Hon. Justice Ada',
        'magisterial_district' => 'Port Harcourt',
        'court_name' => 'Magistrate Court 2',
        'court_number' => 'MC-002',
        'charge_number' => 'CR/002/25',
        'sections_of_law' => json_encode(['Section 1']),
        'filled_at' => now(),
        'assigned_at' => now(),
        'arraigned_at' => now(),
    ]);

    $prosecutorCategoryId = PartyCategory::where('name', 'Prosecutor')->value('id');
    $defendantCategoryId = PartyCategory::where('name', 'Defendant')->value('id');

    $agency = $magistrateCourt->parties()->create([
        'party_category_id' => $prosecutorCategoryId,
        'prosecutor' => 'Economic and Financial Crimes Commission',
    ]);

    $defendant = $magistrateCourt->parties()->create([
        'party_category_id' => $defendantCategoryId,
        'fname' => 'Binkap',
        'lname' => 'Blue Thames',
        'gender' => 'Male',
    ]);

    $case->parties()->attach([$agency->id, $defendant->id]);

    $component = Livewire::test(Detail::class, ['id' => $case->id]);

    expect($component->get('caseTitle'))
        ->toBe('Economic and Financial Crimes Commission Vs. Binkap Blue Thames');
});

it('falls back to the nominal complainant label when no parties exist', function () {
    bootstrapCaseDependencies();

    Permission::firstOrCreate(['name' => 'view cases']);

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Magistrate Court Four',
        'phone' => '08055551234',
        'id_number' => 'MC-004',
        'location' => 'Abuja',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $user->givePermissionTo('view cases');

    actingAs($user);

    $case = Cases::create([
        'caseable_id' => $magistrateCourt->id,
        'caseable_type' => MagistrateCourt::class,
        'detention_center_id' => DetentionCenter::first()->id,
        'quarter_id' => Quarter::first()->id,
        'bail_status_id' => BailStatus::first()->id,
        'case_category_id' => CaseCategory::first()->id,
        'case_status_id' => CaseStatus::first()->id,
        'magistrate_name' => 'Hon. Justice Uche',
        'magisterial_district' => 'Abuja',
        'court_name' => 'Magistrate Court 4',
        'court_number' => 'MC-004',
        'charge_number' => 'CR/004/25',
        'sections_of_law' => json_encode(['Section 2']),
        'filled_at' => now(),
        'assigned_at' => now(),
        'arraigned_at' => now(),
    ]);

    $component = Livewire::test(Detail::class, ['id' => $case->id]);

    expect($component->get('caseTitle'))
        ->toBe('Nominal Complainant Vs. Defendants');
});
