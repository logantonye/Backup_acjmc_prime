<?php

namespace App\Models;

use App\Observers\PartyObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PartyObserver::class)]
class Party extends Model
{
    protected $fillable = [
        'partyable_type',
        'partyable_id',
        'party_category_id',
        'status_id',
        'fname',
        'mname',
        'lname',
        'phone',
        'email',
        'nationality',
        'state',
        'lga',
        'dob',
        'occupation',
        'gender',
        'religion',
        'tribe',
        'division',
        'prosecutor',
    ];

    protected function casts()
    {
        return [
            'dob' => 'datetime',
        ];
    }

    public function category()
    {
        return $this->belongsTo(PartyCategory::class, 'party_category_id');
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class);
    }

    public function cases()
    {
        return $this->belongsToMany(Cases::class);
    }

    public function courtCases()
    {
        return $this->belongsToMany(CourtCase::class);
    }

    public function status()
    {
        return $this->belongsTo(PartyStatus::class, 'status_id');
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function partyable()
    {
        return $this->morphTo();
    }

    public function fullName(): string
    {
        $name = trim(collect([$this->fname, $this->mname, $this->lname])
            ->filter(fn (?string $part) => filled($part))
            ->implode(' '));

        if ($name !== '') {
            return $name;
        }

        if (filled($this->prosecutor)) {
            return $this->prosecutor;
        }

        if (filled($this->division)) {
            return $this->division;
        }

        return '';
    }
}
