<?php

namespace App\Models\Profiles;

use App\Models\Report;
use App\Models\Convict;
use App\Models\Returns;
use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;

class MagistrateCourtDivision extends Model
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
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function fullName()
    {
        return $this->name;
    }

    public function cases()
    {
        return $this->morphMany(\App\Models\Cases::class, 'caseable');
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

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }
}
