<?php

namespace App\Models;

use App\Observers\CaseObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(CaseObserver::class)]
class Cases extends Model
{
    protected $fillable = [
        'caseable_id',
        'detention_center_id',
        'quarter_id',
        'caseable_type',
        'bail_status_id',
        'case_category_id',
        'case_status_id',
        'magistrate_name',
        'magisterial_district',
        'court_name',
        'court_number',
        'charge_number',
        // 'offences',
        'sections_of_law',
        'filled_at',
        'assigned_at',
        'arraigned_at',
        'next_adjourned_at',
        'disposed_at',
        'evidence',
        'judgement_outcome',
    ];

    protected function casts()
    {
        return [
            'filled_at' => 'datetime',
            'assigned_at' => 'datetime',
            'arraigned_at' => 'datetime',
            'next_adjourned_at' => 'datetime',
            'disposed_at' => 'datetime',
            'evidence' => 'array',
        ];
    }

    public function caseable()
    {
        return $this->morphTo();
    }

    public function parties()
    {
        return $this->belongsToMany(Party::class);
    }

    public function bailStatus()
    {
        return $this->belongsTo(BailStatus::class, 'bail_status_id');
    }

    public function category()
    {
        return $this->belongsTo(CaseCategory::class, 'case_category_id');
    }

    public function quarter()
    {
        return $this->belongsTo(Quarter::class, 'quarter_id');
    }

    public function detentionCenter()
    {
        return $this->belongsTo(DetentionCenter::class, 'detention_center_id');
    }

    public function status()
    {
        return $this->belongsTo(CaseStatus::class, 'case_status_id');
    }

    public function returns()
    {
        return $this->belongsToMany(Returns::class, 'cases_returns');
    }

    public function offences()
    {
        return $this->belongsToMany(Offence::class, 'cases_offence', 'cases_id', 'offence_id');
    }

    public function chargeNumbers()
    {
        return $this->morphMany(ChargeNumber::class, 'chargeable');
    }
}
