<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quarter extends Model
{
    protected $fillable = ['name'];

    public function cases()
    {
        return $this->hasMany(\App\Models\Cases::class);
    }
}
