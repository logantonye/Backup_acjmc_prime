<?php

namespace App\Livewire\Components;

use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class MessageBadge extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    #[On('message-read')]
    #[On('new-message')]
    #[On('message-sent')]
    public function updateCount()
    {
        // Count unread messages where current user is the receiver
        $this->count = Message::unread()
            ->where('receiver_id', Auth::user()->profileable_id)
            ->where('receiver_type', Auth::user()->profileable_type)
            ->count();
    }

    public function pollForNewMessages()
    {
        $previousCount = $this->count;
        $this->updateCount();

        // If count increased, new messages arrived
        if ($this->count > $previousCount) {
            // Could dispatch browser notification or flash message here if needed
            flash()->info('You have new messages!');
        }
    }

    public function render()
    {
        return view('livewire.components.message-badge');
    }
}
