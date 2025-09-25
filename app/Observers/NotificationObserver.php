<?php

namespace App\Observers;

use App\Events\NotificationEvent;
use App\HistoryCategory;
use App\Models\Notification;

class NotificationObserver
{
    /**
     * Handle the Notification "created" event.
     */
    public function created(Notification $notification): void
    {
        $notification->notifiable->histories()->create([
            'history_category_id' => HistoryCategory::NOTIFICATION->value,
            'description' => $notification->message,
        ]);
        event(new NotificationEvent(notification: $notification));
    }

    /**
     * Handle the Notification "updated" event.
     */
    public function updated(Notification $notification): void
    {
        //
    }

    /**
     * Handle the Notification "deleted" event.
     */
    public function deleted(Notification $notification): void
    {
        //
    }

    /**
     * Handle the Notification "restored" event.
     */
    public function restored(Notification $notification): void
    {
        //
    }

    /**
     * Handle the Notification "force deleted" event.
     */
    public function forceDeleted(Notification $notification): void
    {
        //
    }
}
