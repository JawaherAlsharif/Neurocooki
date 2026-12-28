<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\SponsorshipRequest;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SponsorshipTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_request_is_saved_with_the_right_package(): void
    {
        $this->postJson('/sponsorships', [
            'organization' => 'نادي الإبداع',
            'contact_name' => 'سارة',
            'phone' => '0555555555',
            'event_date' => now()->addWeek()->toDateString(),
            'days' => 2,
            'per_day' => 200,
        ])->assertCreated();

        $this->assertSame('الباقة المتوسطة', SponsorshipRequest::first()->package);
    }

    public function test_package_rule_follows_the_packages_in_the_database(): void
    {
        $this->assertSame('regular', Package::classify(99)[0]);
        $this->assertSame('الباقة الصغرى', Package::classify(100)[1]->name_ar);
        $this->assertSame('الباقة الصغرى', Package::classify(200)[1]->name_ar);
        $this->assertSame('between', Package::classify(220)[0]);
        $this->assertSame('الباقة المتوسطة', Package::classify(250)[1]->name_ar);
        $this->assertSame('custom', Package::classify(501)[0]);

        // the admin changes a range and the rule follows
        Package::where('name_ar', 'الباقة الصغرى')->update(['max_qty' => 249]);
        $this->assertSame('الباقة الصغرى', Package::classify(220)[1]->name_ar);
    }

    public function test_hidden_packages_are_ignored(): void
    {
        Package::query()->update(['is_active' => false]);

        $this->assertSame('regular', Package::classify(300)[0]);
    }
}
