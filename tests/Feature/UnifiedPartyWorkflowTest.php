<?php

<<<<<<< HEAD
use App\Livewire\App\CourtCase\Create\Parties;
use App\Livewire\App\CourtCase\Create\Party;
=======
use App\Livewire\App\Case\Create\Parties;
use App\Livewire\App\Case\Create\Party;
>>>>>>> main
use App\Livewire\Components\PartyLinker;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('unified party component structure is correct', function () {
    // Test Parties component has unified structure like Suspects
    $component = Livewire::test(Parties::class);

    // Should have computed property method
    expect($component->instance())
        ->toHaveMethod('parties')
        ->toHaveProperty('selected')
        ->toHaveProperty('search')
        ->toHaveProperty('filter');

    // Should use AccessControl trait
    expect(class_uses($component->instance()))
        ->toContain('App\Concerns\AccessControl');
});

it('party creation component has proper event dispatch', function () {
    // Test Party creation component uses unified events
    $component = Livewire::test(Party::class);

    // Component should have proper structure
    expect($component->instance())
        ->toHaveProperty('fname')
        ->toHaveProperty('lname')
        ->toHaveProperty('phone');
});

it('computed properties are properly configured', function () {
    $component = Livewire::test(Parties::class);

    // Test computed property exists and is properly attributed
    $reflection = new ReflectionClass($component->instance());
    $method = $reflection->getMethod('parties');
    $attributes = $method->getAttributes();

    expect($attributes)->not->toBeEmpty()
        ->and($attributes[0]->getName())->toBe('Livewire\Attributes\Computed');
});

it('access control trait is properly used', function () {
    $component = Livewire::test(Parties::class);

    // Should use AccessControl trait
    expect(class_uses($component->instance()))
        ->toContain('App\Concerns\AccessControl');

    // Should have access control methods
    expect($component->instance())
        ->toHaveMethod('canCreate')
        ->toHaveMethod('canUpdate')
        ->toHaveMethod('canView');
});

it('party linker integrates with unified events', function () {
    $component = Livewire::test(PartyLinker::class);

    // Should have proper methods for unified workflow
    expect($component->instance())
        ->toHaveMethod('refreshLinkedParties')
        ->toHaveMethod('updateParties');
});

it('event listeners are properly configured', function () {
    // Test Parties component listens for correct events
    $reflection = new ReflectionClass(Parties::class);
    $method = $reflection->getMethod('handlePartyCreated');
    $attributes = $method->getAttributes();

    expect($attributes)->not->toBeEmpty();

    // Check for On attribute with correct event
    $onAttributes = array_filter($attributes, function ($attr) {
        return $attr->getName() === 'Livewire\Attributes\On';
    });

    expect($onAttributes)->not->toBeEmpty();
});
