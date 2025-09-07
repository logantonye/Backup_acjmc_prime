<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Models\Report;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Commissioner extends Model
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

    public function scopeMe($query)
    {
        return $query->where('id', Auth::user()->profile->id);
    }

    public function scopeOthers($query)
    {
        return $query->where('id', '!=', Auth::user()->profile->id);
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }
}
