<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notifications extends Component
{
    public $notifications;

    public function mount()
    {
        $this->notifications = Auth::user()->profile->notifications()->orderBy('created_at', 'desc')->get();
    }

    public function markAsRead(int $id)
    {
        $notification = Auth::user()->profile->notifications()->findOrFail($id);
        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
        }
        if ($notification->link) {
            $this->redirect($notification->link, navigate: true);
        }
    }

    public function render()
    {
        return view('livewire.app.notifications');
    }
}
