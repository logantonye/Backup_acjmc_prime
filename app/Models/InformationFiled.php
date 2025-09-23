<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InformationFiled extends Model
{
    protected $fillable = [
        'fileable_id',
        'fileable_type',
        'remand_application_number',
        'ccr_number',
        'offences',
        'section_of_law',
        'magistrate_name',
        'court_name',
        'court_number',
        'magisterial_district',
        'filed_at',
        'court_filed',
        'charge_number',
    ];

    protected function casts()
    {
        return [
            'filed_at' => 'datetime',
        ];
    }

    public function fileable()
    {
        return $this->morphTo();
    }

    public function parties()
    {
        return $this->belongsToMany(Party::class, 'information_filed_party', 'information_filed_id', 'party_id');
    }
}
