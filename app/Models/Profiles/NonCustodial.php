<?php

namespace App\Models\Profiles;

use App\Models\Report;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Model;
use App\Concerns\Models\SharedRelations;
use App\Models\Convict;
use App\Models\NonCustodialConvict;

class NonCustodial extends Model
{
    use SharedRelations;

    protected $fillable = [
        'fname',
        'lname',
        'phone',
        'id_number',
        'location',
    ];


    public function reports()
    {
        return $this->morphMany(Report::class, 'reportable');
    }

    public function fullName()
    {
        return collect([
            Str::of($this->fname)->title(),
            Str::of($this->lname)->title(),
        ])->implode(' ');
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
