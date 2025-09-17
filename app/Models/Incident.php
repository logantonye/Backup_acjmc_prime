<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    ];

    protected function casts()
    {
        return [
            'happened_at' => 'datetime',
        ];
    }
}
