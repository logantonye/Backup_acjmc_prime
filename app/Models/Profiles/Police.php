<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\Complaint;
use App\Models\DppCaseFile;
<<<<<<< HEAD
use App\Models\DppInformationFiled;
=======
>>>>>>> main
use App\Models\DppLegalAdvice;
use App\Models\Report;
use App\Models\Suspect;
use App\Models\Victim;
use App\Models\Witness;
use Database\Factories\PoliceFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Police extends Model
{
    use HasFactory, ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    protected static function newFactory(): PoliceFactory
    {
        return PoliceFactory::new();
    }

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

    public function transferredSuspect()
    {
        return $this->morphMany(Suspect::class, 'creator');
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

<<<<<<< HEAD
    public function dppInformationFiles()
    {
        return $this->morphMany(DppInformationFiled::class, 'receivable');
    }

=======
>>>>>>> main
    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
