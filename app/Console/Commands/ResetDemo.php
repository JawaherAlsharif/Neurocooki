<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ResetDemo extends Command
{
    protected $signature = 'demo:reset {--force : run even when DEMO_MODE is off}';

    protected $description = 'Put the demo store back to its starting data';

    public function handle(): int
    {
        if (! config('demo.enabled') && ! $this->option('force')) {
            $this->error('DEMO_MODE is off. Use --force if you really want to wipe the data.');

            return self::FAILURE;
        }

        // uploaded files from visitors go too
        // (when they live in the database, migrate:fresh already removes them)
        if (! config('filesystems.in_database')) {
            foreach (['receipts'] as $dir) {
                Storage::disk('local')->deleteDirectory($dir);
            }
            foreach (['menu', 'events', 'reviews'] as $dir) {
                Storage::disk('public')->deleteDirectory($dir);
            }
        }

        $this->call('migrate:fresh', ['--seed' => true, '--force' => true]);
        $this->call('cache:clear');

        $this->info('Demo data is back to the start.');

        return self::SUCCESS;
    }
}
