<?php

namespace App\Models;


class Permission extends \Spatie\Permission\Models\Permission
{
    protected $with = ['models'];

    public function models()
    {
        return $this->hasMany(PermissionModel::class);
    }

    public function modelsForRole($roleId)
    {
        return $this->models()->where('role_id', $roleId);
    }

    public function getModelsForRole($roleId)
    {
        return $this->modelsForRole($roleId)->pluck('model')->toArray();
    }

    /**
     * Check if a user with a specific role can perform this permission on a model
     */
    public function allowsModelForRole($modelClass, $roleId): bool
    {
        return $this->modelsForRole($roleId)->where('model', $modelClass)->exists();
    }

    /**
     * Check if a user can perform this permission on a model
     */
    public function allowsModelForUser($modelClass, $user): bool
    {
        $userRole = $user->roles->first();
        if (! $userRole) {
            return false;
        }
        return $this->allowsModelForRole($modelClass, $userRole->id);
    }
}
