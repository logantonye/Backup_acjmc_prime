<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InmateStatus extends Model
{
    protected $fillable = [
        'name',
    ];

    public function inmates()
    {
        return $this->hasMany(Inmate::class);
    }
}
