<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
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
        Gate::define('manage', fn (User $user, string $section) => $user->canManage($section));

        // counters next to the admin menu items
        View::composer('admin.layout', function ($view) {
            $view->with('navCounts', [
                'orders' => Order::where('status', 'pending')->count(),
                'sponsorships' => SponsorshipRequest::where('status', 'new')->count(),
            ]);
        });
    }
}
