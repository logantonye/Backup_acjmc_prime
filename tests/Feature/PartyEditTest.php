<?php

use App\Livewire\App\Parties\Edit;
use App\Models\User;
use Livewire\Livewire;

it('component renders without errors', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);

    expect($component)->not->toBeNull();
    $component->assertStatus(200);
});

it('shows modal when showModal is true', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);
    $component->set('showModal', true);

    expect($component->get('showModal'))->toBeTrue();
});

it('closes modal when closeModal is called', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);
    $component->set('showModal', true);
    $component->call('closeModal');

    expect($component->get('showModal'))->toBeFalse();
});

it('initializes with correct default values', function () {
    $this->actingAs(User::factory()->create());

    $component = Livewire::test(Edit::class);

    expect($component->get('showModal'))->toBeFalse();
    expect($component->get('party'))->toBeNull();
    expect($component->get('mname'))->toBe('');
    expect($component->get('phone'))->toBe('');
    expect($component->get('email'))->toBe('');
});
