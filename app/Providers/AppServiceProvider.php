<?php

namespace App\Providers;

use App\Models\Permission;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Gate::define('view divisions for', function ($user, $modelClass) {
        //     if (! $user->hasPermissionTo('view divisions')) {
        //         return false;
        //     }
        //     $permission = Permission::where('name', 'view divisions')->first();
        //     return $permission && $permission->allowsModelForUser($modelClass, $user);
        // });
    }
}
