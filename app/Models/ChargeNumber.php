<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChargeNumber extends Model
{
    protected $fillable = [
        'chargeable_id',
        'chargeable_type',
        'name',
    ];

    public function chargeable()
    {
        return $this->morphTo();
    }
}
