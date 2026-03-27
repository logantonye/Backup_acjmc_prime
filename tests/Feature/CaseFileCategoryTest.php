<?php

use App\Enums\CaseFileCategory;
use App\Livewire\App\CaseFiles;
use App\Livewire\App\CaseFiles\Create as CaseFileCreate;
use App\Models\CaseFile;
use App\Models\PartyCategory;
use App\Models\Profiles\ChiefRegistrar;
use App\Models\Profiles\Dpp;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Profiles\TacticalDivision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function seedRequiredPartyCategories(): void
{
    foreach (
        ['Prosecutor', 'Defendant', 'Complainant', 'Nominal Complainant'] as $name
    ) {
        PartyCategory::query()->firstOrCreate(['name' => $name]);
    }
}

function createUserWithCaseFilePermissions(array $permissions): User
{
    $profile = MagistrateCourt::create([
        'name' => 'Magistrate Court Kano',
        'phone' => '08000000001',
        'id_number' => 'MC-001',
        'location' => 'Kano',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    foreach ($permissions as $permissionName) {
        Permission::firstOrCreate(['name' => $permissionName]);
        $user->givePermissionTo($permissionName);
    }

    return $user;
}

function createChiefRegistrarUser(): User
{
    $profile = ChiefRegistrar::create([
        'name' => 'Chief Registrar Office',
        'phone' => '08000000002',
        'id_number' => 'CR-001',
        'location' => 'Kano',
    ]);

    return User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => ChiefRegistrar::class,
    ]);
}

it('has the correct case file category enum values', function () {
    $categories = CaseFileCategory::cases();

    expect($categories)
        ->toHaveCount(2)
        ->and(CaseFileCategory::OldDppCases->value)
        ->toBe(1)
        ->and(CaseFileCategory::RemandApplicationCases->value)
        ->toBe(2);
});

it('returns correct labels for case file categories', function () {
    expect(CaseFileCategory::OldDppCases->label())
        ->toBe('Old DPP Cases')
        ->and(CaseFileCategory::RemandApplicationCases->label())
        ->toBe('Remand Application Cases');
});

it('casts category to enum on case file model', function () {
    seedRequiredPartyCategories();

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Test Magistrate Court',
        'phone' => '08012345678',
        'id_number' => 'TMC-001',
        'location' => 'Lagos',
    ]);

    $chiefRegistrar = ChiefRegistrar::create([
        'name' => 'Chief Registrar',
        'phone' => '08000000003',
        'id_number' => 'CR-002',
        'location' => 'Lagos',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    actingAs($user);

    $caseFile = CaseFile::create([
        'category' => CaseFileCategory::OldDppCases->value,
        'fileable_id' => $magistrateCourt->id,
        'fileable_type' => MagistrateCourt::class,
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'remand_application_number' => 'RA-2024-001',
        'ccr_number' => 'CCR-2024-001',
        'magistrate_name' => 'Hon. Justice Test',
        'court_name' => 'Test Court',
        'court_number' => 'CT-001',
        'magisterial_district' => 'Test District',
    ]);

    expect($caseFile->category)
        ->toBeInstanceOf(CaseFileCategory::class)
        ->and($caseFile->category)
        ->toBe(CaseFileCategory::OldDppCases)
        ->and($caseFile->category->label())
        ->toBe('Old DPP Cases');
});

it('can store remand application cases category', function () {
    seedRequiredPartyCategories();

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Test Magistrate Court 2',
        'phone' => '08012345679',
        'id_number' => 'TMC-002',
        'location' => 'Abuja',
    ]);

    $chiefRegistrar = ChiefRegistrar::create([
        'name' => 'Chief Registrar 2',
        'phone' => '08000000004',
        'id_number' => 'CR-003',
        'location' => 'Abuja',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    actingAs($user);

    $caseFile = CaseFile::create([
        'category' => CaseFileCategory::RemandApplicationCases->value,
        'fileable_id' => $magistrateCourt->id,
        'fileable_type' => MagistrateCourt::class,
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'remand_application_number' => 'RA-2024-002',
        'ccr_number' => 'CCR-2024-002',
        'magistrate_name' => 'Hon. Justice Test 2',
        'court_name' => 'Test Court 2',
        'court_number' => 'CT-002',
        'magisterial_district' => 'Test District 2',
    ]);

    expect($caseFile->category)
        ->toBe(CaseFileCategory::RemandApplicationCases)
        ->and($caseFile->category->label())
        ->toBe('Remand Application Cases');
});

it('shows category field in create form', function () {
    seedRequiredPartyCategories();
    createChiefRegistrarUser();

    $user = createUserWithCaseFilePermissions(['send case file']);

    actingAs($user);

    $component = Livewire::test(CaseFileCreate::class);

    expect($component->get('categories'))->toHaveCount(2);
});

it('validates category is required when creating case file', function () {
    seedRequiredPartyCategories();
    createChiefRegistrarUser();

    TacticalDivision::create([
        'name' => 'Test Division',
        'phone' => '08055559999',
        'id_number' => 'TD-01',
        'location' => 'Kano',
    ]);

    $user = createUserWithCaseFilePermissions(['send case file']);

    actingAs($user);

    Livewire::test(CaseFileCreate::class)
        ->set('category', null)
        ->set('remand_application_number', 'RA-2024-003')
        ->set('magistrate_name', 'Hon. Justice Test')
        ->set('court_name', 'Test Court')
        ->set('court_number', 'CT-003')
        ->set('magisterial_district', 'Test District')
        ->set('offences', 'Test Offence')
        ->set('section_of_law', 'Section 1')
        ->set('date_sent', now()->toDateString())
        ->call('create')
        ->assertHasErrors(['category']);
});

it('validates category must be a valid enum value', function () {
    seedRequiredPartyCategories();
    createChiefRegistrarUser();

    $user = createUserWithCaseFilePermissions(['send case file']);

    actingAs($user);

    Livewire::test(CaseFileCreate::class)
        ->set('category', 999)
        ->set('remand_application_number', 'RA-2024-004')
        ->set('magistrate_name', 'Hon. Justice Test')
        ->set('court_name', 'Test Court')
        ->set('court_number', 'CT-004')
        ->set('magisterial_district', 'Test District')
        ->set('offences', 'Test Offence')
        ->set('section_of_law', 'Section 1')
        ->set('date_sent', now()->toDateString())
        ->call('create')
        ->assertHasErrors(['category']);
});

it('provides categories computed property in case files list', function () {
    seedRequiredPartyCategories();

    $user = createUserWithCaseFilePermissions(['send case file']);

    actingAs($user);

    $component = Livewire::test(CaseFiles::class, ['type' => 'sent']);

    expect($component->get('categories'))->toHaveCount(2);
});

it('filters case files by category', function () {
    seedRequiredPartyCategories();

    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Filter Test Court',
        'phone' => '08012345680',
        'id_number' => 'FTC-001',
        'location' => 'Lagos',
    ]);

    $chiefRegistrar = ChiefRegistrar::create([
        'name' => 'Filter Test Chief Registrar',
        'phone' => '08000000005',
        'id_number' => 'CR-004',
        'location' => 'Lagos',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    Permission::firstOrCreate(['name' => 'send case file']);
    $user->givePermissionTo('send case file');

    actingAs($user);

    // Create case files with different categories
    CaseFile::create([
        'category' => CaseFileCategory::OldDppCases->value,
        'fileable_id' => $magistrateCourt->id,
        'fileable_type' => MagistrateCourt::class,
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'remand_application_number' => 'RA-OLD-001',
        'magistrate_name' => 'Hon. Justice Old',
        'court_name' => 'Old Court',
        'court_number' => 'OLD-001',
        'magisterial_district' => 'Old District',
    ]);

    CaseFile::create([
        'category' => CaseFileCategory::RemandApplicationCases->value,
        'fileable_id' => $magistrateCourt->id,
        'fileable_type' => MagistrateCourt::class,
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'remand_application_number' => 'RA-REM-001',
        'magistrate_name' => 'Hon. Justice Remand',
        'court_name' => 'Remand Court',
        'court_number' => 'REM-001',
        'magisterial_district' => 'Remand District',
    ]);

    // Test filtering by Old DPP Cases
    $component = Livewire::test(CaseFiles::class, ['type' => 'sent'])->set(
        'category',
        CaseFileCategory::OldDppCases->value,
    );

    $caseFiles = $component->get('caseFiles');
    expect($caseFiles)
        ->toHaveCount(1)
        ->and($caseFiles->first()->category)
        ->toBe(CaseFileCategory::OldDppCases);

    // Test filtering by Remand Application Cases
    $component->set(
        'category',
        CaseFileCategory::RemandApplicationCases->value,
    );

    $caseFiles = $component->get('caseFiles');
    expect($caseFiles)
        ->toHaveCount(1)
        ->and($caseFiles->first()->category)
        ->toBe(CaseFileCategory::RemandApplicationCases);

    // Test no filter (all categories)
    $component->set('category', null);

    $caseFiles = $component->get('caseFiles');
    expect($caseFiles)->toHaveCount(2);
});
