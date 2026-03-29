<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\CaseFile;
use App\Models\LegalAdvice;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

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
        return $this->morphOne(User::class, 'profileable');
    }
}
