<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('calculates detention duration correctly on frontend', function () {
    $user = User::factory()->create();
    $user->assignRole('police');
    $this->actingAs($user);

    $page = visit('/app/complaints/create');

    $page->assertSee('Complaint Info')
        ->click('Add Suspect')
        ->waitFor('[x-show="levelStep == 1"]')
        ->assertSee('Suspect Info')
        ->click('Next') // Go to Level 2 with detention fields
        ->waitFor('[x-show="levelStep == 2"]')
        ->assertSee('Date of Detention')
        ->assertSee('Date of Release')
        ->assertSee('Duration Of Detention');

    // Test same day detention
    $page->fill('[x-model="detentionDate"]', '2025-01-01')
        ->fill('[x-model="releaseDate"]', '2025-01-01')
        ->pause(500) // Allow Alpine.js to calculate
        ->assertInputValue('[x-model="detentionDuration"]', 'Same day');

    // Test single day detention
    $page->fill('[x-model="detentionDate"]', '2025-01-01')
        ->fill('[x-model="releaseDate"]', '2025-01-02')
        ->pause(500)
        ->assertInputValue('[x-model="detentionDuration"]', '1 day');

    // Test multiple days detention
    $page->fill('[x-model="detentionDate"]', '2025-01-01')
        ->fill('[x-model="releaseDate"]', '2025-01-05')
        ->pause(500)
        ->assertInputValue('[x-model="detentionDuration"]', '4 days');

    // Test invalid date order
    $page->fill('[x-model="detentionDate"]', '2025-01-05')
        ->fill('[x-model="releaseDate"]', '2025-01-01')
        ->pause(500)
        ->assertSee('Error: Release date must be on or after detention date');
});

it('validates release date is not before detention date', function () {
    $user = User::factory()->create();
    $user->assignRole('police');
    $this->actingAs($user);

    $page = visit('/app/complaints/create');

    $page->click('Add Suspect')
        ->waitFor('[x-show="levelStep == 1"]')
        ->click('Next') // Go to Level 2
        ->waitFor('[x-show="levelStep == 2"]');

    // Set detention date first
    $page->fill('[x-model="detentionDate"]', '2025-01-05');

    // Verify min attribute is set correctly on release date field
    $page->assertAttribute('[x-model="releaseDate"]', 'min', '2025-01-05');
});
