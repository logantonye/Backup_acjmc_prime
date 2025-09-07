<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OffenceCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function suspects()
    {
        return $this->belongsToMany(Suspect::class, 'offence_category_suspect');
    }
}
