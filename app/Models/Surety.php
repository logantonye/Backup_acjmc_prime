<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surety extends Model
{
    protected $fillable = [
        'suspect_id',
        'name',
        'gender',
        'nationality',
        'state',
        'lga',
        'dob',
        'occupation',
        'bailed_at',
        'address',
    ];

    protected function casts()
    {
        return [
            'dob' => 'datetime',
            'bailed_at' => 'datetime',
        ];
    }

    public function suspect()
    {
        return $this->belongsTo(Suspect::class);
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }
}
