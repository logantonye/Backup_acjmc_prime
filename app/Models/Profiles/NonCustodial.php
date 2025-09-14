<?php

namespace App\Models\Profiles;

use App\Models\Report;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;
use App\Concerns\ProfileNameTrait;
use App\Models\NonCustodialConvict;

class NonCustodial extends Model
{
    use SharedRelations, ProfileNameTrait;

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

    public function convicts()
    {
        return $this->morphMany(NonCustodialConvict::class, 'convictable');
    }


    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
