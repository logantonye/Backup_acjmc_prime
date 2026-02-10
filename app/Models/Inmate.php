<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Inmate extends Model
{
    protected $fillable = [
        'inmateable_id',
        'inmateable_type',
        'inmate_status_id',
        'inmate_category_id',
        'custody_number',
        'name',
        'admitted_at',
        'gender',
        'marital_status',
        'contact_address',
        'residential_address',
        'residential_lga',
        'phone_email',
        'kin_name',
        'kin_address',
        'kin_phone_email',
        'kin_relationship',
        'court_id',
        'charge_number',
        'judge_magistrate',
        'section_of_law',
        'sentence',
        'term',
        'released_at',
        'prosecuting_agency',
        'remark',
        'judicial_division',
        'arraigned_at',
        'sentenced_at',
    ];

    protected function casts()
    {
        return [
            'admitted_at' => 'datetime',
            'released_at' => 'datetime',
            'arraigned_at' => 'datetime',
            'sentenced_at' => 'datetime',
        ];
    }

    public function status()
    {
        return $this->belongsTo(InmateStatus::class, 'inmate_status_id');
    }

    public function category()
    {
        return $this->belongsTo(InmateCategory::class, 'inmate_category_id');
    }

    public function inmateable()
    {
        return $this->morphTo();
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class);
    }

    public function court()
    {
        return $this->belongsTo(User::class, 'court_id');
    }

    public function initials(): string
    {
        return Str::substr($this->name, 0, 1);
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }
}
