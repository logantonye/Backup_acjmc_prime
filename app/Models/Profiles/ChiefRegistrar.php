<?php

namespace App\Models\Profiles;

use App\Models\Report;
use App\Models\CaseFile;
use App\Models\LegalAdvice;
use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;

class ChiefRegistrar extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function caseFiles()
    {
        return $this->morphMany(CaseFile::class, 'forwardable');
    }

    public function legalAdvices()
    {
        return $this->morphMany(LegalAdvice::class, 'forwardable');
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
