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

test('search works with profile type names', function () {
    $profile1 = Police::factory()->create(['fname' => 'Alice', 'lname' => 'Johnson']);
    $profile2 = Police::factory()->create(['fname' => 'Bob', 'lname' => 'Wilson']);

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

    // Test search by profile type name
    $component = Livewire::test(Messages::class)
        ->set('search', 'Police');

    $profiles = $component->instance()->profiles;
    expect($profiles)->toHaveCount(1); // Should find Bob Wilson (excluding self)
    expect($profiles->first()->profileable_type)->toBe(Police::class);

    // Test partial search
    $component->set('search', 'Pol');
    $profiles = $component->instance()->profiles;
    expect($profiles)->toHaveCount(1);

    // Test case-insensitive search
    $component->set('search', 'police');
    $profiles = $component->instance()->profiles;
    expect($profiles)->toHaveCount(1);
});

test('last messages are preloaded to avoid N+1 queries', function () {
    $profile1 = Police::factory()->create(['fname' => 'Alice', 'lname' => 'Johnson']);
    $profile2 = Police::factory()->create(['fname' => 'Bob', 'lname' => 'Wilson']);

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

    // Create a message
    \App\Models\Message::create([
        'sender_id' => $profile1->id,
        'sender_type' => Police::class,
        'receiver_id' => $profile2->id,
        'receiver_type' => Police::class,
        'content' => 'Hello from Alice to Bob!',
    ]);

    $component = Livewire::test(Messages::class);
    $profiles = $component->instance()->profiles;

    // Verify that lastMessage is preloaded on the user object
    expect($profiles)->toHaveCount(1);
    $user = $profiles->first();
    expect($user)->toHaveProperty('lastMessage');
    expect($user->lastMessage)->not->toBeNull();
    expect($user->lastMessage->content)->toBe('Hello from Alice to Bob!');
});
