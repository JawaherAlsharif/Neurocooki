<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClearDemo extends Command
{
    protected $signature = 'demo:clear {--force : skip the question}';

    protected $description = 'Remove the sample customers, orders and sponsorship requests, keep everything else';

    public function handle(): int
    {
        $users = User::where('is_demo', true)->where('is_admin', false)->pluck('id');
        $orders = Order::whereIn('user_id', $users)->get(['id', 'receipt_path']);
        $sponsorships = SponsorshipRequest::where('is_demo', true)->count();

        if ($users->isEmpty() && $sponsorships === 0) {
            $this->info('No sample data left.');

            return self::SUCCESS;
        }

        $this->line("This removes {$users->count()} sample customers, {$orders->count()} orders and {$sponsorships} sponsorship requests.");
        $this->line('Menu, packages, pages, settings, admins and real customers stay.');

        if (! $this->option('force') && ! $this->confirm('Continue?')) {
            return self::FAILURE;
        }

        DB::transaction(function () use ($users, $orders) {
            Order::whereIn('id', $orders->pluck('id'))->delete();
            User::whereIn('id', $users)->delete();
            SponsorshipRequest::where('is_demo', true)->delete();
        });

        Storage::disk('local')->delete($orders->pluck('receipt_path')->filter()->all());

        $this->info('Sample data removed. Set SEED_DEMO=false in .env so it is not added again.');

        return self::SUCCESS;
    }
}
