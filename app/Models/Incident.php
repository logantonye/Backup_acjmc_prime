<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Incident extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'other',
        'description',
        'location',
        'happened_at',
        'response_message',
        'responder_id',
        'responded_at',
    ];

    protected function casts(): array
    {
        return [
            'happened_at' => 'datetime',
            'responded_at' => 'datetime',
        ];
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function responder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responder_id');
    }
}
