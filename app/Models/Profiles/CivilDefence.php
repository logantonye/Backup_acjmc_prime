<?php

namespace App\Models\Profiles;

use App\Models\Report;
use App\Models\Victim;
use App\Models\Officer;
use App\Models\Suspect;
use App\Models\Witness;
use App\Models\Complaint;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;

class CivilDefence extends Model
{
    use SharedRelations, ProfileNameTrait;

    protected $fillable = [
        'fname',
        'lname',
        'phone',
        'id_number',
        'location',
    ];

    public function complaints()
    {
        return $this->morphMany(Complaint::class, 'complaint');
    }

    public function transferred()
    {
        return $this->morphMany(Complaint::class, 'complaint_from');
    }

    public function suspects()
    {
        return $this->morphMany(Suspect::class, 'profile');
    }

    public function victims()
    {
        return $this->morphMany(Victim::class, 'victimable');
    }

    public function witnesses()
    {
        return $this->morphMany(Witness::class, 'witnessable');
    }

    public function officers()
    {
        return $this->morphMany(Officer::class, 'officerable');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
