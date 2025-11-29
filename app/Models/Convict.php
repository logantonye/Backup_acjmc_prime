<?php

namespace App\Models;

use App\Observers\ConvictObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ConvictObserver::class)]
class Convict extends Model
{
    protected $fillable = [
        'convictable_id',
        'convictable_type',
        'status_id',
        'category_id',
        'fname',
        'mname',
        'lname',
        'phone_number',
        'occupation',
        'state',
        'lga',
        'nationality',
        'dob',
        'religion',
        'tribe',
        'gender',
        'magistrate_judge',
        'convicted_at',
        'court_name',
        'court_number',
        'charge_number',
        'sentence',
    ];

    protected function casts()
    {
        return [
            'dob' => 'datetime',
            'convicted_at' => 'datetime',
        ];
    }

    public function status()
    {
        return $this->belongsTo(ConvictStatus::class, 'status_id');
    }

    public function category()
    {
        return $this->belongsTo(ConvictCategory::class, 'category_id');
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class);
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function reports()
    {
        return $this->belongsToMany(Report::class);
    }

    public function convictable()
    {
        return $this->morphTo();
    }

    public function fullName()
    {
        return "{$this->fname} {$this->mname} {$this->lname}";
    }
}
