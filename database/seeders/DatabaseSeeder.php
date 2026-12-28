<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // is_admin is not mass assignable, so set it directly
        $admin = User::firstOrNew(['email' => config('demo.admin.email')]);
        $admin->forceFill([
            'name' => 'NeuroCookie Admin',
            'password' => config('demo.admin.password'),
            'is_admin' => true,
            'role' => 'owner',
            'email_verified_at' => now(),
        ])->save();

        $this->call([
            MenuSeeder::class,
            EventSeeder::class,
            ReviewSeeder::class,
            ContentSeeder::class,
        ]);

        // a ready customer account and sample orders to try the store with (SEED_DEMO in .env)
        if (config('demo.seed')) {
            $customer = User::firstOrNew(['email' => config('demo.customer.email')]);
            $customer->forceFill([
                'name' => 'نورة',
                'phone' => '0512345678',
                'password' => config('demo.customer.password'),
                'email_verified_at' => now(),
                'is_demo' => true,
            ])->save();

            $customer->addresses()->firstOrCreate(
                ['label' => 'البيت'],
                ['district' => 'الروضة', 'address' => 'شارع الأمير سلطان', 'is_default' => true],
            );

            // skipped while running tests
            if (! app()->runningUnitTests()) {
                $this->call(DemoOrdersSeeder::class);
            }
        }
    }
}
