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
        Gate::define('create-report-for', function ($user, $modelClass) {
            if (! $user->hasPermissionTo('create report')) {
                return false;
            }
            $permission = Permission::where('name', 'create report')->first();
            return $permission && $permission->allowsModelForUser($modelClass, $user);
        });
    }
}
