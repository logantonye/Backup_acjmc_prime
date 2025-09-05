<?php

namespace App\Models\Profiles;

use Illuminate\Database\Eloquent\Model;

class Naptip extends Model
{
    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
