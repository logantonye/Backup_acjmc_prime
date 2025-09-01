<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class File extends Model
{
    protected $fillable = [
        'file_id',
        'file_type',
        'path',
    ];

    public function owner()
    {
        return $this->morphTo(__METHOD__);
    }
}
