<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $courts = collect(json_decode(file_get_contents(database_path('seeders/json/high_courts.json')), associative: true));
        $collection = collect(json_decode(file_get_contents(database_path('seeders/json/users.json')), associative: true));
        $roles = $collection->pluck('role')
            ->merge($courts->pluck('role'))
            ->unique();
        $roles->each(function (string $role) {
            $role = new Role([
                'role' => $role,
            ]);
            $role->save();
        });
        $collection->each(function (array $user) {
            $user = new User($user);
            $user->password = Hash::make('1');
            $user->email_verified_at = now();
            $user->save();
        });
        $courts->each(function ($court) {
            $user = new User($court);
            $user->password = Hash::make('1');
            $user->email_verified_at = now();
            $user->save();
        });
    }
}
