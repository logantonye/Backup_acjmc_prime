<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartyCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function parties()
    {
        return $this->hasMany(Party::class);
    }
}
