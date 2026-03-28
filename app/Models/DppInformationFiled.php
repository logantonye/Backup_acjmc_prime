<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DppInformationFiled extends Model
{
    protected $fillable = [
        'fileable_id',
        'fileable_type',
<<<<<<< HEAD
        'receivable_id',
        'receivable_type',
=======
>>>>>>> main
        'ccr_number',
        'complainant',
        'ipo',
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

<<<<<<< HEAD
    public function receivable()
    {
        return $this->morphTo();
    }

=======
>>>>>>> main
    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'dpp_information_filed_suspect', 'dpp_information_filed_id', 'suspect_id');
    }
}
