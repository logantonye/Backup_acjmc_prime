<?php

namespace App\Models;

class Permission extends \Spatie\Permission\Models\Permission
{
    protected $with = ['models'];

    public function models()
    {
        return $this->hasMany(PermissionModel::class);
    }
}
