<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class File extends Model
{
    protected $fillable = [
        'file_id',
        'file_type',
        'path',
    ];

    public function owner()
    {
        return $this->morphTo(__FUNCTION__, 'file_type', 'file_id');
    }

    public function file()
    {
        return Storage::url($this->path);
    }
}
