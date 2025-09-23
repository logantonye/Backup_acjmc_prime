<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Victim extends Model
{
    protected $fillable = [
        'victimable_id',
        'victimable_type',
        'fname',
        'lname',
        'email',
        'phone',
        'state',
        'lga',
        'gender',
        'nationality',
    ];

    public function victimable()
    {
        return $this->morphTo();
    }

    public function complaints()
    {
        return $this->belongsTo(Complaint::class);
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
