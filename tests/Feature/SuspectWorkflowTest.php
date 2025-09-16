<?php

use App\Models\Suspect;
use App\Models\SuspectStatus;
use App\Models\User;
use Livewire\Livewire;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('can filter suspects correctly', function () {
    // Create test user
    $user = User::factory()->create();
    $this->actingAs($user);

    // Create status
    $status = SuspectStatus::firstOrCreate(['name' => 'Free']);

    // Create suspects directly without complex relationships
    $suspect1 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'John',
        'lname' => 'Doe',
        'suspect_status_id' => $status->id,
        'phone' => '1234567890',
        'gender' => 'male',
        'nationality' => 'Nigerian',
    ]);

    $suspect2 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'Jane',
        'lname' => 'Smith',
        'suspect_status_id' => $status->id,
        'phone' => '0987654321',
        'gender' => 'female',
        'nationality' => 'Nigerian',
    ]);

    // Test the Suspects component
    $component = Livewire::test(\App\Livewire\App\Complaints\Create\Suspects::class);

    // First check if component loads
    $component->assertSee('Link Suspect(s)');

    // Check if suspects are visible (their names should be present)
    $component->assertSee('John')
        ->assertSee('Jane');

    // Test search functionality
    $component->set('search', 'John')
        ->assertSee('John');
});

it('select all respects current filters', function () {
    // Create test user
    $user = User::factory()->create();
    $this->actingAs($user);

    // Create status
    $status = SuspectStatus::firstOrCreate(['name' => 'Free']);

    // Create suspects directly
    $suspect1 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'John',
        'lname' => 'Doe',
        'suspect_status_id' => $status->id,
        'phone' => '1234567890',
        'gender' => 'male',
        'nationality' => 'Nigerian',
    ]);

    $suspect2 = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'Jane',
        'lname' => 'Smith',
        'suspect_status_id' => $status->id,
        'phone' => '0987654321',
        'gender' => 'female',
        'nationality' => 'Nigerian',
    ]);

    // Test select all with filter
    Livewire::test(\App\Livewire\App\Complaints\Create\Suspects::class)
        ->set('search', 'John')
        ->call('selectAll')
        ->assertSet('selected', [$suspect1->id]); // Should only select filtered suspect
});

it('adds new suspect to list without clearing state', function () {
    // Create test user
    $user = User::factory()->create();
    $this->actingAs($user);

    // Create status
    $status = SuspectStatus::firstOrCreate(['name' => 'Free']);

    // Create existing suspect
    $existingSuspect = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'Existing',
        'lname' => 'Suspect',
        'suspect_status_id' => $status->id,
        'phone' => '1234567890',
        'gender' => 'male',
        'nationality' => 'Nigerian',
    ]);

    $suspectsComponent = Livewire::test(\App\Livewire\App\Complaints\Create\Suspects::class)
        ->set('selected', [$existingSuspect->id])
        ->set('search', 'Existing');

    // Simulate new suspect added
    $newSuspect = Suspect::create([
        'profile_type' => 'App\Models\Police',
        'profile_id' => 1,
        'fname' => 'New',
        'lname' => 'Suspect',
        'suspect_status_id' => $status->id,
        'phone' => '0987654321',
        'gender' => 'female',
        'nationality' => 'Nigerian',
    ]);

    $suspectsComponent
        ->call('refreshSuspectsList', $newSuspect->toArray())
        ->assertSet('selected', [$existingSuspect->id]) // Should preserve selection
        ->assertSet('search', 'Existing'); // Should preserve search
});
