<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = [
        'officerable_id',
        'officerable_type',
        'name',
    ];

    public function officerable()
    {
        return $this->morphTo('officerable');
    }

    public function complaints()
    {
        return $this->belongsToMany(Complaint::class);
    }
}
