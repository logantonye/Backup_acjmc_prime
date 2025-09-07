<?php

namespace App\Models\Profiles;

use App\Concerns\Models\SharedRelations;
use App\Models\Complaint;
use App\Models\Officer;
use App\Models\Report;
use App\Models\Suspect;
use App\Models\Victim;
use App\Models\Witness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class Police extends Model
{
    use HasFactory, SharedRelations;

    protected $fillable = [
        'fname',
        'lname',
        'phone',
        'id_number',
        'location',
    ];

    public function complaints()
    {
        return $this->morphMany(Complaint::class, 'complaint');
    }

    public function transferred()
    {
        return $this->morphMany(Complaint::class, 'complaint_from');
    }

    public function suspects()
    {
        return $this->morphMany(Suspect::class, 'profile');
    }

    public function victims()
    {
        return $this->morphMany(Victim::class, 'victimable');
    }

    public function witnesses()
    {
        return $this->morphMany(Witness::class, 'witnessable');
    }

    public function officers()
    {
        return $this->morphMany(Officer::class, 'officerable');
    }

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

    public function getNameAttribute()
    {
        return $this->fullName();
    }

    public function user()
    {
        return $this->morphOne(\App\Models\User::class, 'profileable');
    }

    public function scopeMe($query)
    {
        return $query->where('id', Auth::user()->profile->id);
    }

    public function scopeOthers($query)
    {
        return $query->whereNot('id', Auth::user()->profile->id);
    }
}
