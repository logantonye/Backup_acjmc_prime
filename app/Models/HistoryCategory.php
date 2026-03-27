<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistoryCategory extends Model
{
    protected $fillable = [
        'name',
    ];

    public function histories()
    {
        return $this->hasMany(History::class);
    }
}
