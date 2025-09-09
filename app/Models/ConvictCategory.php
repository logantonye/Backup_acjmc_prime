<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConvictCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function convicts()
    {
        return $this->hasMany(Convict::class);
    }
}
