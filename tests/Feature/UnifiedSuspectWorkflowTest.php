<?php

use App\Livewire\App\Complaints\Create\Suspect;
use App\Livewire\App\Complaints\Create\Suspects;

it('unified suspect component structure is correct', function () {
    // Test that the unified component has all necessary methods
    $component = new Suspects;

    expect($component)->toHaveProperty('search')
        ->and($component)->toHaveProperty('filter')
        ->and($component)->toHaveProperty('selected');

    expect(method_exists($component, 'suspects'))->toBeTrue()
        ->and(method_exists($component, 'handleSuspectCreated'))->toBeTrue()
        ->and(method_exists($component, 'clearFilters'))->toBeTrue()
        ->and(method_exists($component, 'selectAll'))->toBeTrue();
});

it('suspect creation component has proper event dispatch', function () {
    // Test that the Suspect component has the submit method
    $component = new Suspect;

    expect(method_exists($component, 'submit'))->toBeTrue();

    // Test that Suspects component has event handler
    $reflection = new ReflectionClass(Suspects::class);
    $methods = $reflection->getMethods();
    $hasHandler = collect($methods)->contains(function ($method) {
        $attributes = $method->getAttributes();

        return collect($attributes)->contains(function ($attr) {
            return $attr->getName() === 'Livewire\Attributes\On' &&
                in_array('suspect-created-broadcast', $attr->getArguments());
        });
    });

    expect($hasHandler)->toBeTrue('Unified component should handle suspect creation broadcasts');
});

it('computed properties are properly configured', function () {
    // Test that the suspects method is marked as computed
    $reflection = new ReflectionClass(Suspects::class);
    $method = $reflection->getMethod('suspects');

    $attributes = $method->getAttributes();
    $hasComputedAttribute = collect($attributes)->contains(function ($attr) {
        return $attr->getName() === 'Livewire\Attributes\Computed';
    });

    expect($hasComputedAttribute)->toBeTrue('suspects method should be marked as Computed');
});

it('access control trait is properly used', function () {
    // Test that Suspects component uses AccessControl trait
    $traits = class_uses_recursive(Suspects::class);
    expect(in_array('App\Concerns\AccessControl', $traits))->toBeTrue('Suspects component should use AccessControl trait');

    $component = new Suspects;
    expect(method_exists($component, 'getSuspectsQuery'))->toBeTrue();
});
