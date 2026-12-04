<?php

namespace App\Providers;

use App\Models\Country;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        
    }

    public function boot(): void
    {
        Gate::define('create-country', fn (User $user) => true);

        Gate::define('manage-country', function (User $user, Country $country) {
            return !$country->trashed() && ($user->is_admin || $user->id === $country->user_id);
        });

        Gate::define('restore-country', function (User $user) {
            return (bool) $user->is_admin;
        });

        Gate::define('force-delete-country', function (User $user) {
            return (bool) $user->is_admin;
        });
    }
}
