<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Models\Convict;
use App\Models\CourtCase;
use App\Models\Returns;
use Illuminate\Database\Eloquent\Model;

class HighCourtDivision extends Model
{
    use SharedRelations;

    protected $fillable = [
        'name',
    ];

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function fullName()
    {
        return $this->name;
    }

    public function courtCases()
    {
        return $this->morphMany(CourtCase::class, 'caseable');
    }

    public function parties()
    {
        return $this->morphMany(\App\Models\Party::class, 'partyable');
    }

    public function convicts()
    {
        return $this->morphMany(Convict::class, 'convictable');
    }

    public function returns()
    {
        return $this->morphMany(Returns::class, 'returnable');
    }
}
