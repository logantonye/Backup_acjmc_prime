<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Witness extends Model
{
    protected $fillable = [
        'user_id',
        'fname',
        'lname',
        'email',
        'phone',
        'state',
        'gender',
        'nationality',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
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
