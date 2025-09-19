<?php

use App\Livewire\Components\ConvictLinker;
use App\Livewire\App\Reports\Create\Convicts;

it('can instantiate convict linker component', function () {
    $component = new ConvictLinker();
    expect($component)->toBeInstanceOf(ConvictLinker::class);
});

it('can instantiate convicts selection component', function () {
    $component = new Convicts();
    expect($component)->toBeInstanceOf(Convicts::class);
});

it('convict linker starts with empty array', function () {
    $component = new ConvictLinker();
    $component->mount();
    expect($component->convicts)->toBe([]);
});

it('convict linker can accept initial convicts', function () {
    $convicts = [
        ['id' => 1, 'fname' => 'John', 'mname' => 'A', 'lname' => 'Doe'],
        ['id' => 2, 'fname' => 'Jane', 'mname' => 'B', 'lname' => 'Smith']
    ];

    $component = new ConvictLinker();
    $component->mount($convicts);

    expect($component->convicts)->toHaveCount(2);
    expect($component->convicts[0]['fname'])->toBe('John');
});
