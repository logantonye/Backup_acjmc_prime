<?php

use App\Livewire\App\Reports\Create\Convicts;
use App\Livewire\Components\ConvictLinker;
use Livewire\Livewire;

it('can instantiate convict linker component', function () {
    $component = new ConvictLinker;
    expect($component)->toBeInstanceOf(ConvictLinker::class);
});

it('can instantiate convicts selection component', function () {
    $component = new Convicts;
    expect($component)->toBeInstanceOf(Convicts::class);
});

it('convict linker starts with empty array', function () {
    $component = new ConvictLinker;
    $component->mount();
    expect($component->convicts)->toBe([]);
});

it('convict linker can accept initial convicts', function () {
    $convicts = [
        ['id' => 1, 'fname' => 'John', 'mname' => 'A', 'lname' => 'Doe'],
        ['id' => 2, 'fname' => 'Jane', 'mname' => 'B', 'lname' => 'Smith'],
    ];

    $component = new ConvictLinker;
    $component->mount($convicts);

    expect($component->convicts)->toHaveCount(2);
    expect($component->convicts[0]['fname'])->toBe('John');
});

it('convict linker view shows view more button when more than 5 items', function () {
    $convicts = [];
    for ($i = 1; $i <= 7; $i++) {
        $convicts[] = ['id' => $i, 'fname' => "John{$i}", 'mname' => 'A', 'lname' => 'Doe'];
    }

    Livewire::test(ConvictLinker::class, ['convicts' => $convicts])
        ->assertSee('View More (2 additional)')
        ->assertSee('All Linked Convicts (7)');
});

it('can remove convict from list', function () {
    $convicts = [
        ['id' => 1, 'fname' => 'John', 'mname' => 'A', 'lname' => 'Doe'],
        ['id' => 2, 'fname' => 'Jane', 'mname' => 'B', 'lname' => 'Smith'],
    ];

    Livewire::test(ConvictLinker::class, ['convicts' => $convicts])
        ->assertSee('John A Doe')
        ->assertSee('Jane B Smith')
        ->call('removeConvict', 0)
        ->assertDontSee('John A Doe')
        ->assertSee('Jane B Smith');
});

it('displays only first 5 items when more than 5 convicts exist', function () {
    $convicts = [];
    for ($i = 1; $i <= 8; $i++) {
        $convicts[] = ['id' => $i, 'fname' => "John{$i}", 'mname' => 'A', 'lname' => 'Doe'];
    }

    Livewire::test(ConvictLinker::class, ['convicts' => $convicts])
        ->assertSee('John1 A Doe')
        ->assertSee('John5 A Doe')
        ->assertSee('All Linked Convicts (8)'); // Modal contains all items
});
