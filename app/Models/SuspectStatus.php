<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SuspectStatus extends Model
{
    protected $fillable = [
        'name',
    ];

    public function suspects()
    {
        return $this->hasMany(Suspect::class);
    }
}
