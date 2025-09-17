<?php

namespace App\Models\Profiles;

use App\Models\Report;
use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;

class CentralCriminalRecordRegistry extends Model
{
    use ProfileNameTrait, SharedRelations;

    protected $fillable = [
        'name',
        'phone',
        'id_number',
        'location',
    ];

    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
