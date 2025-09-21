<?php

namespace App\Models\Profiles;

use App\Models\Report;
use App\Models\Victim;
use App\Models\Suspect;
use App\Models\Witness;
use App\Models\Complaint;
use App\Models\DppCaseFile;
use App\Models\DppLegalAdvice;
use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;

class TacticalDivision extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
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

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function dppCaseFiles()
    {
        return $this->morphMany(DppCaseFile::class, 'sendable');
    }

    public function dppLegalAdvices()
    {
        return $this->morphMany(DppLegalAdvice::class, 'receivable');
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
