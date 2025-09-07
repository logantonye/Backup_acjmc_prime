<?php

use App\Livewire\App\Messages;
use App\Models\Message;
use App\Models\Profiles\Police;
use App\Models\User;
use Livewire\Livewire;

it('can send a message to another user', function () {
    $sender = User::factory()->create();
    $receiver = User::factory()->create();

    $senderProfile = Police::factory()->create();
    $receiverProfile = Police::factory()->create();

    $sender->update([
        'profileable_id' => $senderProfile->id,
        'profileable_type' => Police::class,
    ]);

    $receiver->update([
        'profileable_id' => $receiverProfile->id,
        'profileable_type' => Police::class,
    ]);

    $this->actingAs($sender);

    Livewire::test(Messages::class)
        ->call('selectProfile', $receiverProfile->id, Police::class)
        ->set('newMessage', 'Hello, this is a test message!')
        ->call('sendMessage')
        ->assertSet('newMessage', '')
        ->assertDispatched('message-sent');

    $this->assertDatabaseHas('messages', [
        'content' => 'Hello, this is a test message!',
        'sender_id' => $senderProfile->id,
        'sender_type' => Police::class,
        'receiver_id' => $receiverProfile->id,
        'receiver_type' => Police::class,
    ]);
});

it('can receive and display messages', function () {
    $sender = User::factory()->create();
    $receiver = User::factory()->create();

    $senderProfile = Police::factory()->create();
    $receiverProfile = Police::factory()->create();

    $sender->update([
        'profileable_id' => $senderProfile->id,
        'profileable_type' => Police::class,
    ]);

    $receiver->update([
        'profileable_id' => $receiverProfile->id,
        'profileable_type' => Police::class,
    ]);

    // Create some messages
    Message::create([
        'content' => 'Hello from sender',
        'sender_id' => $senderProfile->id,
        'sender_type' => Police::class,
        'receiver_id' => $receiverProfile->id,
        'receiver_type' => Police::class,
    ]);

    Message::create([
        'content' => 'Reply from receiver',
        'sender_id' => $receiverProfile->id,
        'sender_type' => Police::class,
        'receiver_id' => $senderProfile->id,
        'receiver_type' => Police::class,
    ]);

    $this->actingAs($sender);

    Livewire::test(Messages::class)
        ->call('selectProfile', $receiverProfile->id, Police::class)
        ->assertSeeText('Hello from sender')
        ->assertSeeText('Reply from receiver');
});

it('validates message content', function () {
    $sender = User::factory()->create();
    $receiver = User::factory()->create();

    $senderProfile = Police::factory()->create();
    $receiverProfile = Police::factory()->create();

    $sender->update([
        'profileable_id' => $senderProfile->id,
        'profileable_type' => Police::class,
    ]);

    $receiver->update([
        'profileable_id' => $receiverProfile->id,
        'profileable_type' => Police::class,
    ]);

    $this->actingAs($sender);

    Livewire::test(Messages::class)
        ->call('selectProfile', $receiverProfile->id, Police::class)
        ->set('newMessage', '') // Empty message
        ->call('sendMessage')
        ->assertHasErrors(['newMessage']);

    Livewire::test(Messages::class)
        ->call('selectProfile', $receiverProfile->id, Police::class)
        ->set('newMessage', str_repeat('a', 1001)) // Too long message
        ->call('sendMessage')
        ->assertHasErrors(['newMessage']);
});

it('can poll for new messages', function () {
    $sender = User::factory()->create();
    $receiver = User::factory()->create();

    $senderProfile = Police::factory()->create();
    $receiverProfile = Police::factory()->create();

    $sender->update([
        'profileable_id' => $senderProfile->id,
        'profileable_type' => Police::class,
    ]);

    $receiver->update([
        'profileable_id' => $receiverProfile->id,
        'profileable_type' => Police::class,
    ]);

    $this->actingAs($receiver);

    $component = Livewire::test(Messages::class)
        ->call('selectProfile', $senderProfile->id, Police::class);

    // Simulate a new message being sent from outside the current session
    Message::create([
        'content' => 'New message from outside',
        'sender_id' => $senderProfile->id,
        'sender_type' => Police::class,
        'receiver_id' => $receiverProfile->id,
        'receiver_type' => Police::class,
    ]);

    $component->call('pollMessages')
        ->assertSeeText('New message from outside');
});
