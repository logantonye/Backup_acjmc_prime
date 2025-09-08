<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    protected $fillable = [
        'complaint_id',
        'profile_type',
        'profile_id',
        'status_id',
        'fname',
        'mname',
        'lname',
        'phone',
        'email',
        'nationality',
        'state',
        'lga',
        'dob',
        'occupation',
        'gender',
        'religion',
        'tribe',
    ];

    protected function casts()
    {
        return [
            'dob' => 'datetime',
        ];
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class);
    }

    public function cases()
    {
        return $this->belongsToMany(Cases::class, 'case_party');
    }

    public function partyable()
    {
        return $this->morphTo();
    }
}
