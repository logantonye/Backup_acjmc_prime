<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppCaseFile extends Model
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

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'dpp_case_file_suspect', 'dpp_case_file_id', 'suspect_id');
    }
}
