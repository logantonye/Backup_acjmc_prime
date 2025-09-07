<?php

use App\Models\Profiles\Police;
use App\Models\User;
use Spatie\Permission\Models\Permission;

test('authenticated user can access messages page', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    Permission::firstOrCreate(['name' => 'message']);
    $user->givePermissionTo('message');

    $response = $this->actingAs($user)->get('/app/messages');

    $response->assertStatus(200)
        ->assertSee('Messages')
        ->assertSee('Search users...')
        ->assertSee('Select a conversation');
});

test('unauthenticated user cannot access messages page', function () {
    $response = $this->get('/app/messages');

    $response->assertRedirect('/login');
});

test('user without message permission cannot access messages page', function () {
    $profile = Police::factory()->create(['fname' => 'Test', 'lname' => 'User']);
    $user = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);

    $response = $this->actingAs($user)->get('/app/messages');

    $response->assertStatus(403);
});
