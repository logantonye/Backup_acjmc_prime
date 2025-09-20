<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppCaseFile extends Model
{
    protected $fillable = [
        'sendable_id',
        'sendable_type',
        'receivable_type',
        'receivable_id',
        'ccr_number',
        'complainant',
        'ipo',
    ];

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'dpp_case_file_suspect', 'dpp_case_file_id', 'suspect_id');
    }
}
