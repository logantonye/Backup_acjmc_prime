<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Suspect extends Model
{
    use HasFactory;

    protected $fillable = [
        'suspect_status_id',
        'profile_id',
        'profile_type',
        'creator_id',
        'creator_type',
        'fname',
        'mname',
        'lname',
        'phone',
        'state',
        'lga',
        'gender',
        'nationality',
        'location_of_arrest',
        'dob',
        'search_warrant',
        'arrest_warrant',
        'occupation',
        'arrested_at',
        'detained_at',
        'released_at',
        'detention_duration',
        'religion',
        'tribe',
        'items',
        'exhibits',
        'arrest_officer',
    ];

    protected function casts()
    {
        return [
            'dob' => 'datetime',
            'arrested_at' => 'datetime',
            'detained_at' => 'datetime',
            'released_at' => 'datetime',
            'search_warrant' => 'boolean',
            'arrest_warrant' => 'boolean',
        ];
    }

    public function creator()
    {
        return $this->morphTo(__FUNCTION__, 'creator_type', 'creator_id');
    }

    public function profile()
    {
        return $this->morphTo('profile');
    }

    public function complaints()
    {
        return $this->belongsToMany(Complaint::class);
    }

    public function images()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function offenceCategory()
    {
        return $this->belongsToMany(OffenceCategory::class, 'offence_category_suspect');
    }

    public function surety()
    {
        return $this->morphOne(Surety::class, 'suretyable');
    }

    public function status()
    {
        return $this->belongsTo(SuspectStatus::class, 'suspect_status_id');
    }

    public function reports()
    {
        return $this->belongsToMany(Report::class);
    }

    public function initials(): string
    {
        return collect([
            $this->fname,
            $this->lname,
        ])->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function fullName()
    {
        return "{$this->fname} {$this->mname} {$this->lname}";
    }
}
