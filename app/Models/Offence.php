<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offence extends Model
{
    protected $fillable = [
        'name',
        'serial_no',
        'section',
    ];

    public function complaints()
    {
        return $this->belongsToMany(Complaint::class);
    }

    public function parties()
    {
        return $this->belongsToMany(Party::class);
    }

    public function convicts()
    {
        return $this->belongsToMany(Convict::class);
    }

    public function inmates()
    {
        return $this->belongsToMany(Inmate::class);
    }
}
