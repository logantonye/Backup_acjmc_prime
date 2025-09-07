<?php

namespace App\Concerns\Models;

use App\Models\History;
use App\Models\Message;
use App\Models\Notification;

trait SharedRelations
{
    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable');
    }

    public function sentMessages()
    {
        return $this->morphMany(Message::class, 'sender');
    }

    public function receivedMessages()
    {
        return $this->morphMany(Message::class, 'receiver');
    }

    public function histories()
    {
        return $this->morphMany(History::class, 'historyable');
    }
}
