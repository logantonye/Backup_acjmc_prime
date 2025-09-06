<?php

namespace App\Models;

use App\Concerns\ProfileNameTrait;
use Illuminate\Database\Eloquent\Model;

class Witness extends Model
{
    use ProfileNameTrait;

    protected $fillable = [
        'witnessable_id',
        'witnessable_type',
        'fname',
        'lname',
        'email',
        'phone',
        'state',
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
}
