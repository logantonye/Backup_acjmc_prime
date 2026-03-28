<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\CaseFile;
use App\Models\DppCaseFile;
use App\Models\DppInformationFiled;
use App\Models\DppLegalAdvice;
use App\Models\InformationFiled;
use App\Models\LegalAdvice;
use App\Models\Party;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class Dpp extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function parties()
    {
        return $this->morphMany(Party::class, 'partyable');
    }

    public function caseFiles()
    {
        return $this->morphMany(CaseFile::class, 'receivable');
    }

    public function dppCaseFiles()
    {
        return $this->morphMany(DppCaseFile::class, 'receivable');
    }

    public function legalAdvices()
    {
        return $this->morphMany(LegalAdvice::class, 'sendable');
    }

    public function dppLegalAdvices()
    {
        return $this->morphMany(DppLegalAdvice::class, 'sendable');
    }

    public function informationFiles()
    {
        return $this->morphMany(InformationFiled::class, 'fileable');
    }

    public function dppInformationFiles()
    {
        return $this->morphMany(DppInformationFiled::class, 'fileable');
    }

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }

    public function oldCases()
    {
        return $this->morphMany(LegalAdvice::class, 'sendable')->old();
    }
}
