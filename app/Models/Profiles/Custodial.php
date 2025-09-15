<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Models\Inmate;
use App\Models\Report;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Custodial extends Model
{
    use SharedRelations;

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

    public function fullName()
    {
        return collect([
            Str::of($this->fname)->title(),
            Str::of($this->lname)->title(),
        ])->implode(' ');
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function inmates()
    {
        return $this->morphMany(Inmate::class, 'inmateable');
    }
}
