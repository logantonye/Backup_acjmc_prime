<?php

use App\Livewire\App\Messages;
use App\Models\Profiles\Police;
use App\Models\User;
use Livewire\Livewire;
use Spatie\Permission\Models\Permission;

test('profile type with backslashes is handled correctly', function () {
    $profile1 = Police::factory()->create(['fname' => 'John', 'lname' => 'Doe']);
    $profile2 = Police::factory()->create(['fname' => 'Jane', 'lname' => 'Smith']);

    $user1 = User::factory()->create([
        'profileable_id' => $profile1->id,
        'profileable_type' => Police::class,
    ]);

    $user2 = User::factory()->create([
        'profileable_id' => $profile2->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user1->givePermissionTo('message');

    $this->actingAs($user1);

    $component = Livewire::test(Messages::class)
        ->call('selectProfile', $profile2->id, Police::class)
        ->assertSet('selectedProfileId', $profile2->id)
        ->assertSet('selectedProfileType', Police::class);

    // Verify the selected user is found correctly
    $selectedUser = $component->instance()->selectedUser;
    expect($selectedUser)->not->toBeNull();
    expect($selectedUser->profileable_id)->toBe($profile2->id);
    expect($selectedUser->profileable_type)->toBe(Police::class);
});

test('search works with profile first and last names', function () {
    $profile1 = Police::factory()->create(['fname' => 'Alice', 'lname' => 'Johnson']);
    $profile2 = Police::factory()->create(['fname' => 'Bob', 'lname' => 'Wilson']);
    $profile3 = Police::factory()->create(['fname' => 'Charlie', 'lname' => 'Johnson']);

    $user1 = User::factory()->create([
        'profileable_id' => $profile1->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user1->givePermissionTo('message');

    $this->actingAs($user1);

    // Test search by first name
    $component = Livewire::test(Messages::class)
        ->set('search', 'Bob');

    $profiles = $component->instance()->profiles;
    expect($profiles)->toHaveCount(1);
    expect($profiles->first()->profile->fname)->toBe('Bob');

    // Test search by last name
    $component->set('search', 'Johnson');
    $profiles = $component->instance()->profiles;
    expect($profiles)->toHaveCount(1); // Should find Charlie Johnson (excluding self)
    expect($profiles->first()->profile->lname)->toBe('Johnson');
    expect($profiles->first()->profile->fname)->toBe('Charlie');
});
