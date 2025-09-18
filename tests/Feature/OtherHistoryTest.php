<?php

use App\Livewire\App\OtherHistory;
use App\Models\User;

it('can render other history page for authorized users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/other-history')
        ->assertSuccessful()
        ->assertSeeLivewire(OtherHistory::class);
});

it('shows navigation tabs', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/other-history')
        ->assertSee('My History')
        ->assertSee('Other History');
});

it('displays other history table with profile column', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get('/other-history')
        ->assertSee('Profile')
        ->assertSee('Category')
        ->assertSee('Action')
        ->assertSee('Time');
});
