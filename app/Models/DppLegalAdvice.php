<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppLegalAdvice extends Model
{
    protected $fillable = [
        'sendable_id',
        'sendable_type',
        'receivable_id',
        'receivable_type',
        'receivable_acknowledged',
        'ccr_number',
        'complainant',
        'ipo',
        'sent_at',
        'received_at',
        'status_id',
    ];

    protected function casts()
    {
        return [
            'sent_at' => 'datetime',
            'received_at' => 'datetime',
            'receivable_acknowledged' => 'boolean',
        ];
    }

    public function sendable()
    {
        return $this->morphTo();
    }

    public function receivable()
    {
        return $this->morphTo();
    }

    public function status()
    {
        return $this->belongsTo(LegalAdviceStatus::class, 'status_id');
    }

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'dpp_legal_advice_suspect', 'dpp_legal_advice_id', 'suspect_id');
    }
}
