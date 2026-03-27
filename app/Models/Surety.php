<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Surety extends Model
{
    protected $fillable = [
        'suretyable_id',
        'suretyable_type',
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

    public function suretyable()
    {
        return $this->morphTo();
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }
}
