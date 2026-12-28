<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Support\DatabaseFiles;
use Illuminate\Filesystem\FilesystemAdapter;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use League\Flysystem\Filesystem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // on Vercel the disk is wiped, so uploads live in the database
        if (config('filesystems.in_database')) {
            config([
                'filesystems.disks.local' => config('filesystems.disks.db-local'),
                'filesystems.disks.public' => config('filesystems.disks.db-public'),
            ]);
        }
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Storage::extend('database', function ($app, array $config) {
            $adapter = new DatabaseFiles($config['name']);

            return new FilesystemAdapter(new Filesystem($adapter, $config), $adapter, $config);
        });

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
