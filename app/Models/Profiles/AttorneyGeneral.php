<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use Illuminate\Database\Eloquent\Model;

class AttorneyGeneral extends Model
{
    use SharedRelations;

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
