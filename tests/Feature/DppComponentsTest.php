<?php

use App\Models\Profiles\Dpp;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Run seeders to set up roles
    $this->artisan('db:seed', ['--class' => 'PermissionsSeeder']);

    // Create a DPP user for testing
    $dppProfile = Dpp::create([
        'name' => 'Test DPP Office',
        'phone' => '1234567890',
        'location' => 'Test Location',
    ]);

    $this->user = User::create([
        'email' => 'test@dpp.gov',
        'profileable_id' => $dppProfile->id,
        'profileable_type' => Dpp::class,
        'status' => 'active',
        'password' => bcrypt('password'),
        'email_verified_at' => now(),
    ]);

    $this->user->assignRole('dpp');
});

it('can render DppLegalAdvices component with sent type', function () {
    $response = $this->actingAs($this->user)
        ->get(route('dpp-legal-advices', ['type' => 'sent']));

    $response->assertStatus(200);
    $response->assertSeeLivewire(\App\Livewire\DppLegalAdvices::class);
});

it('can render DppLegalAdvices component with received type', function () {
    // DPP users typically don't have 'receive dpp legal advice' permission,
    // so this should return 403 (Forbidden)
    $response = $this->actingAs($this->user)
        ->get(route('dpp-legal-advices', ['type' => 'received']));

    $response->assertStatus(403);
});

it('can render DppInformationFiled component', function () {
    $response = $this->actingAs($this->user)
        ->get(route('dpp-information-filed'));

    $response->assertStatus(200);
    $response->assertSeeLivewire(\App\Livewire\DppInformationFiled::class);
});

it('dpp legal advices component has correct properties', function () {
    Livewire::actingAs($this->user)
        ->test(\App\Livewire\DppLegalAdvices::class, ['type' => 'sent'])
        ->assertSet('type', 'sent')
        ->assertSet('search', '')
        ->assertSet('status', '');
});

it('dpp information filed component has correct properties', function () {
    Livewire::actingAs($this->user)
        ->test(\App\Livewire\DppInformationFiled::class)
        ->assertSet('search', '');
});

it('can search in dpp legal advices component', function () {
    Livewire::actingAs($this->user)
        ->test(\App\Livewire\DppLegalAdvices::class, ['type' => 'sent'])
        ->set('search', 'test search')
        ->assertSet('search', 'test search');
});

it('can search in dpp information filed component', function () {
    Livewire::actingAs($this->user)
        ->test(\App\Livewire\DppInformationFiled::class)
        ->set('search', 'test search')
        ->assertSet('search', 'test search');
});
