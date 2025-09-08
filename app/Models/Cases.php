<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cases extends Model
{

    protected $fillable = [
        'complaint_id',
        'caseable_id',
        'detention_center_id',
        'quarter_id',
        'caseable_type',
        'bail_status_id',
        'case_category_id',
        'pod_id',
        'case_status_id',
        'magistrate_name',
        'court_name',
        'court_number',
        'quarter',
        'charge_number',
        'offences',
        'sections_of_law',
        'filled_at',
        'assigned_at',
        'arraigned_at',
        'next_adjourned_at',
        'disposed_at',
    ];

    protected function casts()
    {
        return [
            'filled_at' => 'datetime',
            'assigned_at' => 'datetime',
            'arraigned_at' => 'datetime',
            'next_adjourned_at' => 'datetime',
            'disposed_at' => 'datetime',
        ];
    }

    public function caseable()
    {
        return $this->morphTo();
    }

    public function parties()
    {
        return $this->belongsToMany(Party::class, 'case_party');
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
}
