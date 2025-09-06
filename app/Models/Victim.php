<?php

namespace App\Models;

use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;

class Victim extends Model
{
    use ProfileNameTrait;

    protected $fillable = [
        'victimable_id',
        'victimable_type',
        'fname',
        'lname',
        'email',
        'phone',
        'state',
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
}
