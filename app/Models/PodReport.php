<?php

namespace App\Models;

use App\Observers\PodReportObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(PodReportObserver::class)]
class PodReport extends Model
{
    protected $fillable = [
        'reportable_id',
        'reportable_type',
        'recipient_id',
        'title',
        'start_at',
        'end_at',
        'pod',
        'arrest_count',
        'bail_count',
        'to_court_count',
        'transferred_count',
        'in_detention_count',
        'facility_name',
        'directive_affected',
        'remand_in_correctional',
        'directives_health_care',
        'unknown_to_law',
        'directive_minors',
        'order_arraignment',
        'order_bail',
        'order_illegal',
        'directive_separation',
        'comments',
        'remark',
        'magistrate_name',
        'magistrate_action',
        'officer_name',
    ];

    protected function casts()
    {
        return [
            'visit_at' => 'datetime',
            'start_at' => 'datetime',
            'end_at' => 'datetime',
        ];
    }

    public function files()
    {
        return $this->morphMany(File::class, 'file');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function reportable()
    {
        return $this->morphTo();
    }
}
