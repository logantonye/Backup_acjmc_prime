<?php

namespace App\Models\Profiles;

use Illuminate\Database\Eloquent\Model;

class Efcc extends Model
{
    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
