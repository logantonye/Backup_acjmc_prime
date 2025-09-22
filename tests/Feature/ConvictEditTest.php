<?php

use App\ConvictCategory;
use App\Livewire\App\Convicts\Edit;
use App\Models\Convict;
use App\Models\ConvictCategory as ConvictCategoryModel;
use App\Models\User;
use Livewire\Livewire;

it('can mount the edit component', function () {
    $user = User::create([
        'email' => 'test@example.com',
        'password' => bcrypt('password'),
        'profileable_type' => 'App\\Models\\Police',
        'profileable_id' => 1,
    ]);
    $user->givePermissionTo('create convict');
    $this->actingAs($user);

    $component = Livewire::test(Edit::class);

    expect($component)->toBeInstanceOf(\Livewire\Testing\TestableLivewire::class);
});

it('requires proper authorization', function () {
    $user = User::create([
        'email' => 'test2@example.com',
        'password' => bcrypt('password'),
        'profileable_type' => 'App\\Models\\Police',
        'profileable_id' => 1,
    ]);
    $this->actingAs($user);

    expect(fn() => Livewire::test(Edit::class))
        ->toThrow(\Illuminate\Auth\Access\AuthorizationException::class);
});
