<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppInformationFiled extends Model
{
    protected $fillable = [
        'fileable_id',
        'fileable_type',
        'ccr_number',
        'complainant',
        'ipo',
    ];

    public function fileable()
    {
        return $this->morphTo();
    }

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'dpp_information_filed_suspect', 'dpp_information_filed_id', 'suspect_id');
    }
}
