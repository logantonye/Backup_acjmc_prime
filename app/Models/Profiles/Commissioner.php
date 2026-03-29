<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Commissioner extends Model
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
        return Str::of($this->name)->title();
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
        return $this->morphOne(User::class, 'profileable');
    }
}
