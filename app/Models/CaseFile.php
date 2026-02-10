<?php

namespace App\Models;

use App\Enums\CaseFileCategory;
use App\Observers\CaseFileObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(CaseFileObserver::class)]
class CaseFile extends Model
{
    protected $fillable = [
        'category',
        'fileable_id',
        'fileable_type',
        'forwardable_id',
        'forwardable_type',
        'forwardable_acknowledged',
        'forwardable_acknowledged_at',
        // 'receivable_acknowledged_at',
        'receivable_id',
        'receivable_type',
        'receivable_acknowledged',
        'remand_application_number',
        'ccr_number',
        'offences',
        'section_of_law',
        'magistrate_name',
        'court_name',
        'court_number',
        'magisterial_district',
        'sent_at',
        'forwarded_at',
        'received_at',
    ];

    protected function casts()
    {
        return [
            'category' => CaseFileCategory::class,
            'sent_at' => 'datetime',
            'forwarded_at' => 'datetime',
            'received_at' => 'datetime',
            'forwardable_acknowledged' => 'boolean',
            'receivable_acknowledged' => 'boolean',
            'forwardable_acknowledged_at' => 'datetime',
            // 'receivable_acknowledged_at' => 'datetime',
        ];
    }

    public function fileable()
    {
        return $this->morphTo();
    }

    public function forwardable()
    {
        return $this->morphTo();
    }

    public function receivable()
    {
        return $this->morphTo();
    }

    public function parties()
    {
        return $this->belongsToMany(
            Party::class,
            'case_file_party',
            'case_file_id',
            'party_id',
        );
    }
}
