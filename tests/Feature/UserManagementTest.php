<?php

use App\Livewire\App\Users;
use App\Livewire\App\Users\Create;
use App\Livewire\App\Users\Edit;
use App\Models\Role;
use App\Models\User;
use App\Models\Profiles\Police;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Run permissions seeder before each test
    $this->artisan('db:seed', ['--class' => 'PermissionsSeeder']);
});

test('user management page requires manage users permission', function () {
    $user = User::factory()->create();
    
    $this->actingAs($user)
        ->get('/app/users')
        ->assertStatus(403);
});

test('admin can access user management page', function () {
    $adminRole = Role::where('name', 'admin')->first();
    
    if (!$adminRole) {
        $this->markTestSkipped('Admin role not found in database');
        return;
    }
    
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    $this->actingAs($admin)
        ->get('/app/users')
        ->assertStatus(200)
        ->assertSeeLivewire(Users::class);
});

test('admin can view users list', function () {
    $adminRole = Role::where('name', 'admin')->first();
    
    if (!$adminRole) {
        $this->markTestSkipped('Admin role not found in database');
        return;
    }
    
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    // Create some test users
    $profile1 = Police::create(['fname' => 'John', 'lname' => 'Doe']);
    $profile2 = Police::create(['fname' => 'Jane', 'lname' => 'Smith']);
    
    $user1 = User::factory()->create([
        'profileable_id' => $profile1->id,
        'profileable_type' => Police::class,
        'email' => 'john@example.com'
    ]);
    
    $user2 = User::factory()->create([
        'profileable_id' => $profile2->id,
        'profileable_type' => Police::class,
        'email' => 'jane@example.com'
    ]);
    
    Livewire::actingAs($admin)
        ->test(Users::class)
        ->assertSee('john@example.com')
        ->assertSee('jane@example.com')
        ->assertSee('John Doe')
        ->assertSee('Jane Smith');
});

test('admin can search users', function () {
    $adminRole = Role::where('name', 'admin')->first();
    
    if (!$adminRole) {
        $this->markTestSkipped('Admin role not found in database');
        return;
    }
    
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    $profile1 = Police::create(['fname' => 'John', 'lname' => 'Doe']);
    $profile2 = Police::create(['fname' => 'Jane', 'lname' => 'Smith']);
    
    $user1 = User::factory()->create([
        'profileable_id' => $profile1->id,
        'profileable_type' => Police::class,
        'email' => 'john@example.com'
    ]);
    
    $user2 = User::factory()->create([
        'profileable_id' => $profile2->id,
        'profileable_type' => Police::class,
        'email' => 'jane@example.com'
    ]);
    
    Livewire::actingAs($admin)
        ->test(Users::class)
        ->set('search', 'john')
        ->assertSee('john@example.com')
        ->assertSee('John Doe')
        ->assertDontSee('jane@example.com');
});

test('admin can create a new user', function () {
    $adminRole = Role::where('name', 'admin')->first();
    $policeRole = Role::where('name', 'police')->first();
    
    if (!$adminRole || !$policeRole) {
        $this->markTestSkipped('Required roles not found in database');
        return;
    }
    
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    Livewire::actingAs($admin)
        ->test(Create::class)
        ->set([
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'fname' => 'Test',
            'lname' => 'User',
            'phone' => '1234567890',
            'id_number' => 'ID123',
            'location' => 'Test Location',
            'selectedRole' => 'police',
            'profileType' => 'App\Models\Profiles\Police',
            'status' => 'active'
        ])
        ->call('create')
        ->assertDispatched('user-created');
    
    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'status' => 'active'
    ]);
    
    $newUser = User::where('email', 'test@example.com')->first();
    $this->assertTrue($newUser->hasRole('police'));
    $this->assertEquals('Test', $newUser->profile->fname);
    $this->assertEquals('User', $newUser->profile->lname);
});

test('non-admin cannot delete users', function () {
    $policeRole = Role::where('name', 'police')->first();
    
    if (!$policeRole) {
        $this->markTestSkipped('Police role not found in database');
        return;
    }
    
    $profile = Police::create(['fname' => 'Police', 'lname' => 'User']);
    $policeUser = User::factory()->create([
        'profileable_id' => $profile->id,
        'profileable_type' => Police::class,
    ]);
    $policeUser->assignRole('police');
    
    $otherUser = User::factory()->create();
    
    Livewire::actingAs($policeUser)
        ->test(Users::class)
        ->call('deleteUser', $otherUser->id)
        ->assertStatus(403);
});

test('admin can delete other users but not themselves', function () {
    $adminRole = Role::where('name', 'admin')->first();
    
    if (!$adminRole) {
        $this->markTestSkipped('Admin role not found in database');
        return;
    }
    
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    
    $otherUser = User::factory()->create();
    
    // Test deleting another user
    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('deleteUser', $otherUser->id);
    
    $this->assertDatabaseMissing('users', ['id' => $otherUser->id]);
    
    // Test trying to delete self (should be prevented)
    Livewire::actingAs($admin)
        ->test(Users::class)
        ->call('deleteUser', $admin->id);
    
    $this->assertDatabaseHas('users', ['id' => $admin->id]);
});

test('user management navigation item only visible to authorized users', function () {
    $adminRole = Role::where('name', 'admin')->first();
    $policeRole = Role::where('name', 'police')->first();
    
    if (!$adminRole || !$policeRole) {
        $this->markTestSkipped('Required roles not found in database');
        return;
    }
    
    // Admin should see user management
    $adminProfile = Police::create(['fname' => 'Admin', 'lname' => 'User']);
    $admin = User::factory()->create([
        'profileable_id' => $adminProfile->id,
        'profileable_type' => Police::class,
    ]);
    $admin->assignRole('admin');
    
    $this->actingAs($admin)
        ->get('/app/dashboard')
        ->assertSee('User Management');
    
    // Regular police user should not see user management
    $policeProfile = Police::create(['fname' => 'Police', 'lname' => 'Officer']);
    $policeUser = User::factory()->create([
        'profileable_id' => $policeProfile->id,
        'profileable_type' => Police::class,
    ]);
    $policeUser->assignRole('police');
    
    $this->actingAs($policeUser)
        ->get('/app/dashboard')
        ->assertDontSee('User Management');
});
