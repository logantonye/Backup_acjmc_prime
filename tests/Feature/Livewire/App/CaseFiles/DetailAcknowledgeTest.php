<?php

use App\Enums\CaseFileCategory;
use App\Livewire\App\CaseFiles\Detail;
use App\Models\CaseFile;
use App\Models\Profiles\ChiefRegistrar;
use App\Models\Profiles\Dpp;
use App\Models\Profiles\MagistrateCourt;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

it('can acknowledge case file and create legal advice', function () {
    Event::fake();
    Notification::fake();

    // 1. Setup Permissions
    Permission::firstOrCreate(['name' => 'receive case file']);
    Permission::firstOrCreate(['name' => 'view case file']);

    // 2. Setup Profiles and Users
    $magistrateCourt = MagistrateCourt::create([
        'name' => 'Magistrate Court',
        'phone' => '08011111111',
        'id_number' => 'MC-001',
        'location' => 'Kano',
    ]);
    User::factory()->create([
        'profileable_id' => $magistrateCourt->id,
        'profileable_type' => MagistrateCourt::class,
    ]);

    $chiefRegistrar = ChiefRegistrar::create([
        'name' => 'Chief Registrar',
        'phone' => '08022222222',
        'id_number' => 'CR-001',
        'location' => 'Kano',
    ]);
    User::factory()->create([
        'profileable_id' => $chiefRegistrar->id,
        'profileable_type' => ChiefRegistrar::class,
    ]);

    $dppProfile = Dpp::create([
        'name' => 'DPP Office',
        'phone' => '08033333333',
        'id_number' => 'DPP-001',
        'location' => 'Kano',
    ]);

    $dppUser = User::factory()->create([
        'profileable_id' => $dppProfile->id,
        'profileable_type' => Dpp::class,
    ]);
    $dppUser->givePermissionTo('receive case file');
    $dppUser->givePermissionTo('view case file');

    actingAs($dppUser);

    // 3. Create Case File
    $caseFile = CaseFile::create([
        'category' => CaseFileCategory::RemandApplicationCases,
        'fileable_id' => $magistrateCourt->id,
        'fileable_type' => MagistrateCourt::class,
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'receivable_id' => $dppProfile->id,
        'receivable_type' => Dpp::class,
        'remand_application_number' => 'RA-2024-001',
        'ccr_number' => 'CCR-2024-001',
        'magistrate_name' => 'Hon. Justice Test',
        'court_name' => 'Test Court',
        'court_number' => 'CT-001',
        'magisterial_district' => 'Test District',
        'offences' => json_encode(['Stealing']),
    ]);

    // 4. Test acknowledgement
    Livewire::test(Detail::class, ['id' => $caseFile->id])
        ->call('acknowledge')
        ->assertStatus(200);

    // 5. Assertions
    $caseFile->refresh();
    expect($caseFile->receivable_acknowledged)->toBeTrue()
        ->and($caseFile->received_at)->not->toBeNull();

    $this->assertDatabaseHas('legal_advice', [
        'category' => CaseFileCategory::RemandApplicationCases->value,
        'remand_application_number' => 'RA-2024-001',
        'ccr_number' => 'CCR-2024-001',
        'forwardable_id' => $chiefRegistrar->id,
        'forwardable_type' => ChiefRegistrar::class,
        'receivable_id' => $magistrateCourt->id,
        'receivable_type' => MagistrateCourt::class,
    ]);
});
