<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\CaseFile;
use App\Models\Cases;
use App\Models\Convict;
use App\Models\LegalAdvice;
use App\Models\Party;
use App\Models\Report;
use App\Models\Returns;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class MagistrateFamilyCourt extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $table = 'magistrate_court_divisions';

    protected $fillable = ['name', 'phone', 'id_number', 'location'];

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }

    public function fullName()
    {
        return $this->name;
    }

    public function cases()
    {
        return $this->morphMany(Cases::class, 'caseable');
    }

    public function parties()
    {
        return $this->morphMany(Party::class, 'partyable');
    }

    public function convicts()
    {
        return $this->morphMany(Convict::class, 'convictable');
    }

    public function returns()
    {
        return $this->morphMany(Returns::class, 'returnable');
    }

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function caseFiles()
    {
        return $this->morphMany(CaseFile::class, 'fileable');
    }

    public function legalAdvices()
    {
        return $this->morphMany(LegalAdvice::class, 'receivable');
    }
}
