<?php

namespace App\Models\Profiles;

use Illuminate\Database\Eloquent\Model;

class MagistrateCourtDivision extends Model
{
    protected $fillable = [
        'name',
    ];

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function fullName()
    {
        return $this->name;
    }
}
