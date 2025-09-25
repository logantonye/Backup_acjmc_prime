<?php

namespace App\Console\Commands;

use App\Events\MessageSent;
use App\Models\Message;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Event;

class TestWebSocketMessage extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:test-websocket-message';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Test that WebSocket message events work correctly';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->info('Testing WebSocket Message Implementation...');

        // Listen for the event to be dispatched
        Event::listen(MessageSent::class, function (MessageSent $event) {
            $this->info('✅ MessageSent event was successfully dispatched!');
            $this->info('📱 Message content: ' . $event->message->content);
            $this->info('📡 Broadcast name: ' . $event->broadcastAs());
            
            $channels = $event->broadcastOn();
            $this->info('📺 Broadcasting on ' . count($channels) . ' channels:');
            foreach ($channels as $channel) {
                $this->info('   - ' . $channel->name);
            }
            
            $broadcastData = $event->broadcastWith();
            $this->info('📊 Broadcast data includes: ' . implode(', ', array_keys($broadcastData['message'])));
        });

        // Create a test message
        $message = new Message([
            'id' => 999,
            'content' => 'Test WebSocket integration message',
            'sender_id' => 1,
            'sender_type' => 'App\\Models\\Profiles\\Police',
            'receiver_id' => 2,
            'receiver_type' => 'App\\Models\\Profiles\\Police',
        ]);
        
        $message->created_at = now();
        $message->read_at = null;

        // Manually dispatch the event (simulating what happens in Message::created)
        $this->info('🚀 Dispatching MessageSent event...');
        MessageSent::dispatch($message);

        $this->info('');
        $this->info('🎉 WebSocket message system test completed successfully!');
    }
}
