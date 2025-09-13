<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class PermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('🧹 Cleaning up existing permissions and roles...');

        // Store existing user-role assignments before cleanup
        $userRoles = [];
        Role::query()->each(function ($role) use (&$userRoles) {
            // Save the role name and user IDs that have this role
            $userRoles[$role->name] = $role->users()->pluck('id')->toArray();
        });

        // First remove all permissions from roles to avoid foreign key constraints
        Role::query()->each(function ($role) {
            $role->permissions()->detach();
        });

        // Delete all permission models
        Permission::query()->each(function ($permission) {
            $permission->models()->delete();
        });

        // Delete all permissions and roles
        Permission::query()->delete();
        Role::query()->delete();

        $this->command->info('🌱 Recreating roles and permissions....');
        $this->command->withProgressBar(
            totalSteps: json_decode(file_get_contents(database_path('seeders/json/roles.json')), associative: true),
            callback: function ($roleData) {
                $role = Role::firstOrCreate(['name' => $roleData['name']]);
                $permissions = collect($roleData['permissions'])->map(function ($permissionData) use ($role) {
                    $permission = Permission::firstOrCreate(['name' => $permissionData['name']]);
                    if (! empty($permissionData['models'])) {
                        foreach ($permissionData['models'] as $modelClass) {
                            $permission->models()->firstOrCreate([
                                'role_id' => $role->id,
                                'model' => $modelClass,
                            ]);
                        }
                    }

                    return $permission;
                });
                $role->syncPermissions($permissions->pluck('name')->toArray());
            }
        );

        $this->command->newLine();

        // Reassign roles to users based on stored assignments
        $this->command->info('🔄 Reassigning roles to existing users...');
        foreach ($userRoles as $roleName => $userIds) {
            if (!empty($userIds)) {
                $role = Role::where('name', $roleName)->first();
                if ($role) {
                    $this->command->info("Reassigning role '{$roleName}' to " . count($userIds) . " users");
                    // Reattach the role to all users who previously had it
                    $role->users()->attach($userIds);
                }
            }
        }

        $this->command->newLine(2);
        $this->command->info('✅ Permissions and roles have been refreshed successfully!');
    }
}
