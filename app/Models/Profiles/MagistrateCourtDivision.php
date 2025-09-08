<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use Illuminate\Database\Eloquent\Model;

class MagistrateCourtDivision extends Model
{
    use SharedRelations;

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
