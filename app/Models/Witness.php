<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Witness extends Model
{
    protected $fillable = [
        'witnessable_id',
        'witnessable_type',
        'fname',
        'lname',
        'email',
        'phone',
        'state',
        'lga',
        'gender',
        'nationality',
    ];

    public function witnessable()
    {
        return $this->morphTo();
    }

    public function complaints()
    {
        return $this->belongsToMany(Complaint::class);
    }

    public function image()
    {
        return $this->morphOne(File::class, 'file');
    }

    public function fullName()
    {
        return "{$this->fname} {$this->lname}";
    }
}
