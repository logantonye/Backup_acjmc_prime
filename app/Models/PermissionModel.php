<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermissionModel extends Model
{
    protected $fillable = [
        'permission_id',
        'model',
    ];

    public function permission()
    {
        return $this->belongsTo(Permission::class);
    }
}
