<?php

namespace App\Livewire\App;

use App\Models\Notification;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;
use Livewire\Component;

class Notifications extends Component
{
    public $notifications;

    public $userId = '';

    public function mount()
    {
        $this->loadNotifications();
        $this->userId = Auth::id();
    }

    public function loadNotifications()
    {
        $this->notifications = collect(Auth::user()->profile->notifications()->orderBy('created_at', 'desc')->get());
    }

    #[On('echo-private:notifications.{userId},NotificationEvent')]
    public function incomingNotification($event)
    {
        $notification = new Notification($event['notification']);
        flash()->info(
            title: $notification->title,
            message: $notification->message
        );
        $notification->created_at = Carbon::parse($notification->created_at);
        $this->notifications->prepend($notification);
        $this->dispatch('new-notification');
    }

    public function markAsRead($id)
    {
        if (is_null($id)) {
            $notification = Auth::user()->profile->notifications()->latest()->limit(1)->get()->first();
        } else {
            $notification = Auth::user()->profile->notifications()->findOrFail($id);
        }
        if (! $notification->is_read) {
            $notification->update(['is_read' => true]);
            $this->dispatch('notification-read');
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
