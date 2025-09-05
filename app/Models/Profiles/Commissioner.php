<?php

namespace App\Models\Profiles;

use App\Models\Victim;
use App\Models\History;
use App\Models\Officer;
use App\Models\Suspect;
use App\Models\Witness;
use App\Models\Complaint;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Database\Eloquent\Model;

class Commissioner extends Model
{
    protected $fillable = [
        'fname',
        'lname',
        'phone',
        'id_number',
        'location',
    ];

    // public function history()
    // {
    //     return $this->morphMany(History::class, 'history');
    // }

    // public function complaints()
    // {
    //     return $this->morphMany(Complaint::class, 'complaint');
    // }

    // public function transferred()
    // {
    //     return $this->morphMany(Complaint::class, 'complaint_from');
    // }

    // public function suspects()
    // {
    //     return $this->morphMany(Suspect::class, 'profile');
    // }

    // public function victims()
    // {
    //     return $this->morphMany(Victim::class, 'victimable');
    // }

    // public function witnesses()
    // {
    //     return $this->morphMany(Witness::class, 'witnessable');
    // }

    // public function officers()
    // {
    //     return $this->morphMany(Officer::class, 'officerable');
    // }

    // public function fullName()
    // {
    //     return collect([
    //         Str::of($this->fname)->title(),
    //         Str::of($this->lname)->title()
    //     ])->implode(' ');
    // }

    // public function scopeMe($query)
    // {
    //     return $query->where('id', Auth::user()->profile->id);
    // }

    // public function scopeOthers($query)
    // {
    //     return $query->where('id', '!=', Auth::user()->profile->id);
    // }

    // public function user()
    // {
    //     return $this->morphOne(\App\Models\User::class, 'profileable');
    // }
}
