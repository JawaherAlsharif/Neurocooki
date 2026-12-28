<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\DemoOrdersSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class DemoModeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    private function demoOn(): void
    {
        config(['demo.enabled' => true]);
    }

    public function test_login_page_lists_the_demo_accounts_only_in_demo_mode(): void
    {
        $this->get('/login')->assertDontSee('customer@neurocooki.test');

        $this->demoOn();
        $this->get('/login')->assertSee('customer@neurocooki.test')->assertSee('admin@neurocooki.test');
    }

    public function test_the_login_code_is_shown_on_screen_in_demo_mode(): void
    {
        Mail::fake();
        $this->demoOn();

        $this->post('/login', ['email' => 'customer@neurocooki.test', 'password' => 'password'])->assertRedirect('/login/code');
        $code = session('demo_code');
        $this->get('/login/code')->assertSee($code);

        $this->post('/login/code', ['code' => $code])->assertRedirect('/account/orders');
    }

    public function test_demo_banner_shows_on_the_site(): void
    {
        $this->get('/')->assertDontSee('نسخة عرض ·');

        $this->demoOn();
        $this->get('/')->assertSee('نسخة عرض ·');
    }

    public function test_the_verification_code_is_shown_on_screen(): void
    {
        Mail::fake();
        $this->demoOn();

        $this->post('/register', [
            'name' => 'زائر', 'email' => 'visitor@example.com', 'phone' => '0511111111',
            'password' => 'secret123', 'password_confirmation' => 'secret123',
        ]);

        $code = session('demo_code');
        $this->assertMatchesRegularExpression('/^\d{6}$/', $code);
        $this->get('/verify-email')->assertSee($code);

        $this->post('/verify-email', ['code' => $code])->assertRedirect('/account/orders');
    }

    public function test_shared_demo_accounts_cannot_be_locked(): void
    {
        $this->demoOn();
        $customer = User::firstWhere('email', 'customer@neurocooki.test');

        $this->actingAs($customer)->put('/account/password', [
            'current_password' => 'password', 'password' => 'newpass123', 'password_confirmation' => 'newpass123',
        ])->assertSessionHasErrors('password');

        $this->actingAs($customer)->put('/account/profile', [
            'name' => 'نورة', 'phone' => '0512345678', 'email' => 'mine@example.com',
        ])->assertSessionHasErrors('email');

        $this->assertSame('customer@neurocooki.test', $customer->fresh()->email);
    }

    public function test_reset_command_refuses_without_demo_mode(): void
    {
        $this->artisan('demo:reset')->assertFailed();
    }

    public function test_sample_data_can_be_removed_without_touching_real_data(): void
    {
        $this->seed(DemoOrdersSeeder::class);
        $real = User::factory()->create();
        $realOrder = $real->orders()->create([
            'name' => 'x', 'phone' => '0512345678', 'district' => 'x', 'address' => 'x',
            'delivery_date' => now()->addDays(3), 'total' => 10, 'receipt_path' => 'r.jpg',
        ]);

        $this->assertGreaterThan(100, Order::count());

        $this->artisan('demo:clear', ['--force' => true])->assertSuccessful();

        $this->assertSame(1, Order::count());
        $this->assertModelExists($realOrder);
        $this->assertSame(0, User::where('is_demo', true)->count());
        $this->assertSame(0, SponsorshipRequest::where('is_demo', true)->count());
        $this->assertTrue(User::firstWhere('email', 'admin@neurocooki.test')->is_admin);
        $this->assertGreaterThan(0, Product::count());
    }
}
