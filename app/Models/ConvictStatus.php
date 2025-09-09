<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvictStatus extends Model
{
    protected $fillable = [
        'name',
    ];

    public function convicts()
    {
        return $this->hasMany(Convict::class);
    }
}
