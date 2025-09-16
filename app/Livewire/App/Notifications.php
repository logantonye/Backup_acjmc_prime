<?php

namespace App\Livewire\App;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Notifications extends Component
{
    public $notifications;

    public $lastNotificationCount = 0;

    public function mount()
    {
        $this->loadNotifications();
        $this->lastNotificationCount = $this->getUnreadCount();
    }

    public function loadNotifications()
    {
        $this->notifications = Auth::user()->profile->notifications()->orderBy('created_at', 'desc')->get();
    }

    public function pollNotifications()
    {
        $previousUnreadCount = $this->lastNotificationCount;
        $this->loadNotifications();
        $currentUnreadCount = $this->getUnreadCount();

        // Check if there are new unread notifications
        if ($currentUnreadCount > $previousUnreadCount) {
            // Get the newest unread notifications
            $newNotificationsCount = $currentUnreadCount - $previousUnreadCount;
            $newNotifications = $this->notifications
                ->where('is_read', false)
                ->take($newNotificationsCount);

            // Flash each new notification individually
            foreach ($newNotifications as $notification) {
                flash()->info(
                    title: $notification->title,
                    message: $notification->message
                );
            }

            // Dispatch event to update the notification badge
            $this->dispatch('new-notification');
        }

        $this->lastNotificationCount = $currentUnreadCount;
    }

    private function getUnreadCount(): int
    {
        return $this->notifications->where('is_read', false)->count();
    }

    public function markAsRead(int $id)
    {
        $notification = Auth::user()->profile->notifications()->findOrFail($id);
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
