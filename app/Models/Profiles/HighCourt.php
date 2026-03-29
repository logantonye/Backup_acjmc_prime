<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\Convict;
use App\Models\CourtCase;
use App\Models\Party;
use App\Models\Report;
use App\Models\Returns;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class HighCourt extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function user()
    {
        return $this->morphOne(User::class, 'profileable');
    }

    public function courtCases()
    {
        return $this->morphMany(CourtCase::class, 'caseable');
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
}
