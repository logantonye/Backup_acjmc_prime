<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReturnType extends Model
{
    protected $fillable = [
        'name',
    ];

    public function returns()
    {
        return $this->hasMany(ReturnType::class);
    }
}
