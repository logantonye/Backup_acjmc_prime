<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\CaseFile;
use App\Models\Convict;
use App\Models\LegalAdvice;
use App\Models\Report;
use App\Models\Returns;
use Illuminate\Database\Eloquent\Model;

class MagistrateFamilyCourt extends Model
{
    use ProfileNameTrait, SharedRelations;

<<<<<<< HEAD
    protected $table = 'magistrate_court_divisions';

    protected $fillable = ['name', 'phone', 'id_number', 'location'];

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
=======
    protected $table = "magistrate_court_divisions";

    protected $fillable = ["name", "phone", "id_number", "location"];

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, "profileable");
>>>>>>> main
    }

    public function fullName()
    {
        return $this->name;
    }

    public function cases()
    {
<<<<<<< HEAD
        return $this->morphMany(\App\Models\Cases::class, 'caseable');
=======
        return $this->morphMany(\App\Models\Cases::class, "caseable");
>>>>>>> main
    }

    public function parties()
    {
<<<<<<< HEAD
        return $this->morphMany(\App\Models\Party::class, 'partyable');
=======
        return $this->morphMany(\App\Models\Party::class, "partyable");
>>>>>>> main
    }

    public function convicts()
    {
<<<<<<< HEAD
        return $this->morphMany(Convict::class, 'convictable');
=======
        return $this->morphMany(Convict::class, "convictable");
>>>>>>> main
    }

    public function returns()
    {
<<<<<<< HEAD
        return $this->morphMany(Returns::class, 'returnable');
=======
        return $this->morphMany(Returns::class, "returnable");
>>>>>>> main
    }

    public function reports()
    {
<<<<<<< HEAD
        return $this->morphMany(Report::class, 'reportable');
=======
        return $this->morphMany(Report::class, "reportable");
>>>>>>> main
    }

    public function caseFiles()
    {
<<<<<<< HEAD
        return $this->morphMany(CaseFile::class, 'fileable');
=======
        return $this->morphMany(CaseFile::class, "fileable");
>>>>>>> main
    }

    public function legalAdvices()
    {
<<<<<<< HEAD
        return $this->morphMany(LegalAdvice::class, 'receivable');
=======
        return $this->morphMany(LegalAdvice::class, "receivable");
>>>>>>> main
    }
}
