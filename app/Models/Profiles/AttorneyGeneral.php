<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;

class AttorneyGeneral extends Model
{
    use SharedRelations, ProfileNameTrait;

    protected $fillable = [
        'fname',
        'lname',
        'phone',
        'id_number',
        'location',
    ];


    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
