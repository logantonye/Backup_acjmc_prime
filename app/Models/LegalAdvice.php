<?php

namespace App\Models;

use App\Enums\CaseFileCategory;
use Illuminate\Database\Eloquent\Model;

class LegalAdvice extends Model
{
    protected $fillable = [
        'category',
        'status_id',
        'sendable_id',
        'sendable_type',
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
        'old',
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
            'old' => 'boolean',
            // 'receivable_acknowledged_at' => 'datetime',
        ];
    }

    public function status()
    {
        return $this->belongsTo(LegalAdviceStatus::class, 'status_id');
    }

    public function sendable()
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
            'legal_advice_party',
            'legal_advice_id',
            'party_id',
        );
    }

    public function scopeOld($query)
    {
        return $query->where('old', true);
    }

    public function scopeNotOld($query)
    {
        return $query->where('old', false);
    }
}
