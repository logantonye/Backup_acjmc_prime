<?php

use App\Livewire\App\NonCustodialReports\PreSentenceFastDeliveryForm\Create;
use App\Models\Profiles\NonCustodial;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

it('can display the create form', function () {
    $profile = NonCustodial::create([
        'name' => 'Test NonCustodial Officer',
        'phone' => '123-456-7890',
        'id_number' => 'NC001',
        'location' => 'Test Location',
    ]);

    $user = User::create([
        'email' => 'test@example.com',
        'password' => Hash::make('password'),
        'profileable_id' => $profile->id,
        'profileable_type' => NonCustodial::class,
    ]);

    // Create permission and role
    $permission = Permission::create(['name' => 'create non custodial report']);
    $role = Role::create(['name' => 'non-custodial-officer']);
    $role->givePermissionTo($permission);
    $user->assignRole($role);

    $this->actingAs($user);

    $component = Livewire::test(Create::class);

    $component->assertOk()
        ->assertViewIs('livewire.app.non-custodial-reports.pre-sentence-fast-delivery-form.create');
});

it('validates required fields', function () {
    $profile = NonCustodial::create([
        'name' => 'Test NonCustodial Officer',
        'phone' => '123-456-7890',
        'id_number' => 'NC002',
        'location' => 'Test Location',
    ]);

    $user = User::create([
        'email' => 'test2@example.com',
        'password' => Hash::make('password'),
        'profileable_id' => $profile->id,
        'profileable_type' => NonCustodial::class,
    ]);

    // Create permission and role
    $permission = Permission::firstOrCreate(['name' => 'create non custodial report']);
    $role = Role::firstOrCreate(['name' => 'non-custodial-officer']);
    $role->givePermissionTo($permission);
    $user->assignRole($role);

    $this->actingAs($user);

    Livewire::test(Create::class)
        ->call('save')
        ->assertHasErrors([
            'court_name',
            'officer_name',
            'defendant_name',
        ]);
});

it('can create a new pre sentence fast delivery form', function () {
    $profile = NonCustodial::create([
        'name' => 'Test NonCustodial Officer',
        'phone' => '123-456-7890',
        'id_number' => 'NC002',
        'location' => 'Test Location',
    ]);

    $user = User::create([
        'email' => 'officer@example.com',
        'password' => Hash::make('password'),
        'profileable_id' => $profile->id,
        'profileable_type' => NonCustodial::class,
    ]);

    // Create permission and role
    $permission = Permission::firstOrCreate(['name' => 'create non custodial report']);
    $role = Role::firstOrCreate(['name' => 'non-custodial-officer']);
    $role->givePermissionTo($permission);
    $user->assignRole($role);

    $this->actingAs($user);

    Livewire::test(Create::class)
        ->set([
            'court_name' => 'Test Court',
            'officer_name' => 'Test Officer',
            'officer_rank' => 'Senior Officer',
            'office_address' => '123 Test Street',
            'information_sources' => 'Test sources',
            'defendant_name' => 'John Doe',
            'residential_address' => '456 Test Address',
            'charge_number' => 'CH001',
            'arresting_agency' => 'Police Department',
            'submission_date' => now()->format('Y-m-d'),
            'date_of_birth' => '1990-01-01',
            'age' => 33,
            'gender' => 'male',
            'previous_conviction' => 'no',
            'accepts_responsibility' => 'yes',
            'offence_summary' => 'Test offense summary',
            'offending_pattern' => 'First time offender',
            'motivated_to_comply' => 'yes',
            'victim_issues' => 'No victim impact',
            'offending_analysis' => 'Analysis of the offense',
            'employment_status' => 'employed',
            'marital_status' => 'single',
        ])
        ->call('save')
        ->assertHasNoErrors()
        ->assertRedirect();

    // Assert that the report was created
    $this->assertDatabaseHas('non_custodial_report_data', [
        'court_name' => 'Test Court',
        'officer_name' => 'Test Officer',
        'defendant_name' => 'John Doe',
    ]);
});
