<?php

use App\Livewire\App\CaseFiles\Create as CaseFileCreate;
use App\Livewire\App\OldCases\Create as OldCaseCreate;
use App\Models\Party;
use App\Models\PartyCategory;
use App\Models\Profiles\Dpp;
use App\Models\Profiles\Efcc;
use App\Models\Profiles\TacticalDivision;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

use function Pest\Laravel\actingAs;

uses(RefreshDatabase::class);

function seedPartyCategories(): void
{
    foreach (['Prosecutor', 'Defendant', 'Complainant', 'Nominal Complainant'] as $name) {
        PartyCategory::query()->firstOrCreate(['name' => $name]);
    }
}

function actingAsDppWithPermissions(array $permissions): User
{
    $profile = Dpp::create([
        'name' => 'DPP Office',
        'phone' => '08000000000',
        'id_number' => 'DPP-001',
        'location' => 'Abuja',
    ]);

    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Dpp::class,
    ]);

    foreach ($permissions as $permissionName) {
        Permission::firstOrCreate(['name' => $permissionName]);
        $user->givePermissionTo($permissionName);
    }

    return $user;
}

it('allows old case creation to reuse the shared party manager', function () {
    seedPartyCategories();

    $efccOffice = Efcc::create([
        'name' => 'EFCC Abuja',
        'phone' => '08012345678',
        'id_number' => 'EFCC-ABJ',
        'location' => 'Abuja',
    ]);

    $user = actingAsDppWithPermissions(['create old case file']);

    actingAs($user);

    $selectionKey = base64_encode(Efcc::class . '|' . $efccOffice->id);

    $component = Livewire::test(OldCaseCreate::class)
        ->set('selectedAgencyKey', $selectionKey)
        ->call('addAgencyComplainant')
        ->set('defendantForm.first_name', 'Ada')
        ->set('defendantForm.last_name', 'Okafor')
        ->set('defendantForm.gender', 'Female')
        ->call('addDefendant');

    expect(Party::count())->toBeGreaterThan(0);

    $agencies = $component->get('agencyParties');
    $defendants = $component->get('defendantParties');

    expect($agencies)->toBeArray()
        ->and($agencies)->not->toBeEmpty()
        ->and($defendants)->toHaveCount(1)
        ->and($defendants[array_key_first($defendants)]['display_name'] ?? null)->toBe('Ada Okafor');
});

it('ensures case files can leverage the shared party manager features', function () {
    seedPartyCategories();

    $tacticalDivision = TacticalDivision::create([
        'name' => 'Anti-Kidnapping Squad',
        'phone' => '08055559999',
        'id_number' => 'AKS-01',
        'location' => 'Lagos',
    ]);

    $user = actingAsDppWithPermissions(['send case file']);

    actingAs($user);

    $selectionKey = base64_encode(TacticalDivision::class . '|' . $tacticalDivision->id);

    $component = Livewire::test(CaseFileCreate::class)
        ->set('prosecutingAgencySelection', $selectionKey)
        ->call('addProsecutingAgency')
        ->set('victimForm.first_name', 'Nina')
        ->set('victimForm.last_name', 'Stone')
        ->call('addVictim');

    expect(Party::count())->toBeGreaterThan(1);

    $prosecutors = $component->get('prosecutingAgencyParties');
    $victims = $component->get('victimParties');
    $nominalComplainantId = PartyCategory::where('name', 'Nominal Complainant')->value('id');

    expect($prosecutors)->toBeArray()
        ->and($prosecutors)->not->toBeEmpty()
        ->and($victims)->toHaveCount(1)
        ->and($victims[array_key_first($victims)]['display_name'] ?? null)->toBe('Nina Stone')
        ->and($victims[array_key_first($victims)]['party_category_id'] ?? null)->toBe($nominalComplainantId);
});
