<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class NonCustodialConvict extends Model
{
    protected $fillable = [
        'convictable_id',
        'convictable_type',
        'convict_status_id',
        'convict_category_id',
        'convict_type_id',
        // 'custody_number',
        'name',
        'admitted_at',
        'arraigned_at',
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
        'released_at',
        'prosecuting_agency',
        'remark',
        'judicial_division',
    ];

    protected function casts()
    {
        return [
            'admitted_at' => 'datetime',
            'released_at' => 'datetime',
            'arraigned_at' => 'datetime',
        ];
    }

    public function status()
    {
        return $this->belongsTo(NonCustodialConvictStatus::class, 'convict_status_id');
    }

    public function category()
    {
        return $this->belongsTo(NonCustodialConvictCategory::class, 'convict_category_id');
    }

    public function type()
    {
        return $this->belongsTo(NonCustodialConvictType::class, 'convict_type_id');
    }

    public function convictable()
    {
        return $this->morphTo();
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class, 'non_custodial_convict_offence', 'offence_id', 'convict_id');
    }

    public function surety()
    {
        return $this->morphOne(Surety::class, 'suretyable');
    }

    public function court()
    {
        return $this->belongsTo(User::class, 'court_id');
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function initials(): string
    {
        return Str::substr($this->name, 0, 1);
    }

    public function fullName()
    {
        return $this->name;
    }

    public function reports()
    {
        return $this->belongsToMany(Report::class, 'non_custodial_convict_report', 'non_custodial_convict_id', 'report_id');
    }
}
