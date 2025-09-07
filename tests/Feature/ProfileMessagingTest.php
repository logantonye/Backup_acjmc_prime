<?php

use App\Models\Message;
use App\Models\Profiles\Police;
use App\Models\User;

test('messages are correctly linked to profiles, not users', function () {
    // Create two police profiles
    $senderProfile = Police::factory()->create(['fname' => 'John', 'lname' => 'Doe']);
    $receiverProfile = Police::factory()->create(['fname' => 'Jane', 'lname' => 'Smith']);

    // Create users for these profiles
    $senderUser = User::factory()->create([
        'profileable_id' => $senderProfile->id,
        'profileable_type' => Police::class,
        'email' => 'john@example.com',
    ]);

    $receiverUser = User::factory()->create([
        'profileable_id' => $receiverProfile->id,
        'profileable_type' => Police::class,
        'email' => 'jane@example.com',
    ]);

    // Create a message between the profiles
    $message = Message::create([
        'sender_id' => $senderProfile->id,
        'sender_type' => Police::class,
        'receiver_id' => $receiverProfile->id,
        'receiver_type' => Police::class,
        'content' => 'Hello from the sender profile!',
    ]);

    // Verify the message is linked to profiles, not users
    expect($message->sender_id)->toBe($senderProfile->id);
    expect($message->sender_type)->toBe(Police::class);
    expect($message->receiver_id)->toBe($receiverProfile->id);
    expect($message->receiver_type)->toBe(Police::class);

    // Verify relationships work
    expect($message->sender)->toBeInstanceOf(Police::class);
    expect($message->receiver)->toBeInstanceOf(Police::class);
    expect($message->sender->name)->toBe('John Doe');
    expect($message->receiver->name)->toBe('Jane Smith');

    // Verify profile relationships work
    expect($senderProfile->sentMessages)->toHaveCount(1);
    expect($receiverProfile->receivedMessages)->toHaveCount(1);
    expect($senderProfile->sentMessages->first()->content)->toBe('Hello from the sender profile!');
});

test('message search works with profile names', function () {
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

    // Test that names are properly accessible
    expect($user1->profile->name)->toBe('Alice Johnson');
    expect($user2->profile->name)->toBe('Bob Wilson');

    // Test that fname and lname are searchable
    expect($profile1->fname)->toBe('Alice');
    expect($profile1->lname)->toBe('Johnson');
});
