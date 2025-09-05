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
        Gate::define('create report', function ($user, $modelClass) {
            return $user->hasPermissionTo('create report') &&
                Permission::where('name', 'create report')
                ->whereHas('models', fn($q) => $q->where('model', $modelClass))
                ->exists();
        });
    }
}
