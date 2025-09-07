<?php

use App\Livewire\App\Messages;
use App\Models\Profiles\Police;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

test('messages component can be rendered by authorized users', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    // Create permission if it doesn't exist
    Permission::firstOrCreate(['name' => 'message']);
    $user->givePermissionTo('message');

    $this->actingAs($user);

    Livewire::test(Messages::class)
        ->assertStatus(200)
        ->assertSee('Messages')
        ->assertSee('Search users...');
});

test('messages component requires message permission', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    $this->actingAs($user);

    Livewire::test(Messages::class)
        ->assertForbidden();
});

test('user can search for other users', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user->givePermissionTo('message');

    $this->actingAs($user);

    Livewire::test(Messages::class)
        ->set('search', 'test')
        ->assertSet('search', 'test');
});

test('user can select another profile for chat', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user->givePermissionTo('message');

    $this->actingAs($user);

    Livewire::test(Messages::class)
        ->call('selectProfile', 1, 'App\\Models\\Profiles\\Police')
        ->assertSet('selectedProfileId', 1)
        ->assertSet('selectedProfileType', 'App\\Models\\Profiles\\Police');
});
test('component shows appropriate message when no users found', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user->givePermissionTo('message');

    $this->actingAs($user);

    Livewire::test(Messages::class)
        ->assertSee('No users found');
});
