<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        \App\Models\Review::class => \App\Policies\ReviewPolicy::class,
    ];

    public function boot(): void
    {
        // Bắt buộc nếu bạn đã khai báo $policies thủ công
        $this->registerPolicies();

        Gate::define('admin', function (User $user) {
            return method_exists($user, 'isAdmin')
                ? $user->isAdmin()
                : (bool)($user->is_admin ?? false);
        });
    }
}
