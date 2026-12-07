<?php

namespace App\Providers;

use App\Models\User;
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
        Gate::define('access-admin', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-books', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-categories', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-members', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-loans', fn (User $user): bool => $user->isAdmin());

        Gate::define('access-user', fn (User $user): bool => $user->isUser());
    }
}
