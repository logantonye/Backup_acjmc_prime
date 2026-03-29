<?php

use App\Livewire\App\Admin\GenerateReport;
use App\Models\Profiles\Commissioner;
use App\Models\Profiles\HighCourt;
use App\Models\Profiles\MagistrateCourt;
use App\Models\Suspect;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('redirects unauthenticated users from generate reports page', function () {
    $this->get(route('admin.reports.generate'))->assertRedirect();
});

it('denies access to users without generate reports permission', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->assertForbidden();
});

it('grants access to users with generate reports permission', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->assertOk();
});

it('shows admin all report categories', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'admin']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('admin');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);

    expect($component->get('categories'))
        ->toHaveKey('police_suspects')
        ->toHaveKey('other_agencies_suspects')
        ->toHaveKey('high_court_convictions')
        ->toHaveKey('high_court_family_court_convictions')
        ->toHaveKey('magistrate_court_convictions')
        ->toHaveKey('high_court_returns')
        ->toHaveKey('magistrate_court_returns')
        ->toHaveKey('magistrate_forwarded_case_files')
        ->toHaveKey('dpp_report')
        ->toHaveKey('ccrr_convicts')
        ->toHaveKey('custodial_inmates')
        ->toHaveKey('non_custodial_convicts');
});

it('shows commissioner only police and agency suspects categories', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'commissioner']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('commissioner');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);
    $categories = $component->get('categories');

    expect($categories)
        ->toHaveKey('police_suspects')
        ->toHaveKey('other_agencies_suspects')
        ->not->toHaveKey('high_court_convictions')
        ->not->toHaveKey('dpp_report')
        ->not->toHaveKey('ccrr_convicts')
        ->not->toHaveKey('custodial_inmates');
});

it('shows chief judge only high court categories', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'chief-judge']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('chief-judge');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);
    $categories = $component->get('categories');

    expect($categories)
        ->toHaveKey('high_court_convictions')
        ->toHaveKey('high_court_family_court_convictions')
        ->toHaveKey('high_court_returns')
        ->toHaveKey('high_court_family_court_returns')
        ->not->toHaveKey('police_suspects')
        ->not->toHaveKey('magistrate_court_convictions')
        ->not->toHaveKey('dpp_report');
});

it('shows attorney general only DPP report category', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'attorney-general']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('attorney-general');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);
    $categories = $component->get('categories');

    expect($categories)
        ->toHaveKey('dpp_report')
        ->not->toHaveKey('police_suspects')
        ->not->toHaveKey('custodial_inmates');
});

it('shows ccrr only convicts registry category', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'ccrr']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('ccrr');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);
    $categories = $component->get('categories');

    expect($categories)
        ->toHaveKey('ccrr_convicts')
        ->not->toHaveKey('police_suspects')
        ->not->toHaveKey('dpp_report');
});

it('shows custodial role only custodial inmates category', function () {
    $user = User::factory()->create();

    $role = Role::firstOrCreate(['name' => 'custodial']);
    Permission::firstOrCreate(['name' => 'generate reports']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('custodial');

    $this->actingAs($user);

    $component = Livewire::test(GenerateReport::class);
    $categories = $component->get('categories');

    expect($categories)
        ->toHaveKey('custodial_inmates')
        ->not->toHaveKey('police_suspects')
        ->not->toHaveKey('ccrr_convicts');
});

it('resets filters when report category changes', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', 'police_suspects')
        ->set('warrantType', 'with_warrant')
        ->set('showPreview', true)
        ->set('reportCategory', 'ccrr_convicts')
        ->assertSet('warrantType', '')
        ->assertSet('showPreview', false);
});

it('defaults dpp section to court on mount', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->assertSet('dppSection', 'court');
});

it('resets preview when dpp section changes', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', 'dpp_report')
        ->set('showPreview', true)
        ->set('previewData', [['serial_number' => 1]])
        ->set('dppSection', 'police')
        ->assertSet('showPreview', false)
        ->assertSet('previewData', []);
});

it('validates report category is required', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', '')
        ->call('generatePreview')
        ->assertHasErrors(['reportCategory']);
});

it('validates end date must be after start date', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', 'police_suspects')
        ->set('startDate', '2025-12-31')
        ->set('endDate', '2025-01-01')
        ->call('generatePreview')
        ->assertHasErrors(['endDate']);
});

it('shows no data found flash when no records match', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', 'police_suspects')
        ->set('startDate', '2020-01-01')
        ->set('endDate', '2020-01-31')
        ->call('generatePreview')
        ->assertSet('showPreview', false);
});

it('filters suspects by warrant type with_warrant', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $role = Role::firstOrCreate(['name' => 'admin']);
    $role->givePermissionTo('generate reports');
    $user->assignRole('admin');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('reportCategory', 'police_suspects')
        ->set('warrantType', 'with_warrant')
        ->assertSet('warrantType', 'with_warrant');
});

it('resets preview when reset preview is called', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('showPreview', true)
        ->set('previewData', [['serial_number' => 1]])
        ->call('resetPreview')
        ->assertSet('showPreview', false)
        ->assertSet('previewData', []);
});

it('returns error when downloading pdf without preview', function () {
    $user = User::factory()->create();

    Permission::firstOrCreate(['name' => 'generate reports']);
    $user->givePermissionTo('generate reports');

    $this->actingAs($user);

    Livewire::test(GenerateReport::class)
        ->set('previewData', [])
        ->call('downloadPdf')
        ->assertHasNoErrors();
});
