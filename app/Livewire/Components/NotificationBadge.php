<?php

namespace App\Livewire\Components;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class NotificationBadge extends Component
{
    public $count = 0;

    public function mount()
    {
        $this->updateCount();
    }

    #[On('notification-read')]
    #[On('new-notification')]
    public function updateCount()
    {
        $this->count = Auth::user()->profile->notifications()->where('is_read', false)->count();
    }

    public function render()
    {
        return view('livewire.components.notification-badge');
    }
}
