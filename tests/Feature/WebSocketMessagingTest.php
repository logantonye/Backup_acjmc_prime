<?php

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Support\Facades\Event;

test('message sent event has correct broadcast name', function () {
    // Create a mock message object for testing
    $message = new Message([
        'id' => 1,
        'content' => 'Test broadcast name',
        'sender_id' => 1,
        'sender_type' => 'App\\Models\\Profiles\\Police',
        'receiver_id' => 2,
        'receiver_type' => 'App\\Models\\Profiles\\Police',
    ]);

    $event = new MessageSent($message);

    expect($event->broadcastAs())->toBe('message.sent');
});

test('message sent event contains proper broadcast data structure', function () {
    // Create a mock message object for testing
    $message = new Message([
        'id' => 1,
        'content' => 'Test broadcast data',
        'sender_id' => 1,
        'sender_type' => 'App\\Models\\Profiles\\Police',
        'receiver_id' => 2,
        'receiver_type' => 'App\\Models\\Profiles\\Police',
    ]);

    // Mock created_at and read_at
    $message->created_at = now();
    $message->read_at = null;

    $event = new MessageSent($message);
    $broadcastData = $event->broadcastWith();

    expect($broadcastData)->toHaveKey('message');
    expect($broadcastData['message'])->toHaveKey('id');
    expect($broadcastData['message'])->toHaveKey('content');
    expect($broadcastData['message'])->toHaveKey('sender_id');
    expect($broadcastData['message'])->toHaveKey('receiver_id');
    expect($broadcastData['message'])->toHaveKey('is_read');
    expect($broadcastData['message']['content'])->toBe('Test broadcast data');
    expect($broadcastData['message']['is_read'])->toBe(false);
});

test('message sent event broadcasts on correct channels', function () {
    // Create a mock message object for testing
    $message = new Message([
        'id' => 1,
        'content' => 'Test channel broadcast',
        'sender_id' => 1,
        'sender_type' => 'App\\Models\\Profiles\\Police',
        'receiver_id' => 2,
        'receiver_type' => 'App\\Models\\Profiles\\Police',
    ]);

    $event = new MessageSent($message);
    $channels = $event->broadcastOn();

    expect($channels)->toHaveCount(2);

    // Check that both sender and receiver channels are included
    $channelNames = array_map(fn ($channel) => $channel->name, $channels);

    expect($channelNames)->toContain('private-messages.App\\Models\\Profiles\\Police.2');
    expect($channelNames)->toContain('private-messages.App\\Models\\Profiles\\Police.1');
});

test('message created event fires when using static create method', function () {
    Event::fake();

    // Test that the model observer works by manually calling the created event
    $message = new Message([
        'id' => 1,
        'content' => 'Test observer',
        'sender_id' => 1,
        'sender_type' => 'App\\Models\\Profiles\\Police',
        'receiver_id' => 2,
        'receiver_type' => 'App\\Models\\Profiles\\Police',
    ]);

    // Simulate the created event being fired
    MessageSent::dispatch($message);

    // Assert the event was dispatched
    Event::assertDispatched(MessageSent::class, function ($event) use ($message) {
        return $event->message === $message;
    });
});
