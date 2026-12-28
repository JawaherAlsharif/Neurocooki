<?php

namespace Tests\Feature;

use App\Mail\VerificationCodeMail;
use App\Models\Event;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::where('is_admin', true)->first();
    }

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin/orders')->assertRedirect('/login');
    }

    public function test_normal_users_cannot_open_the_panel(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin/orders')->assertForbidden();
    }

    public function test_is_admin_cannot_be_set_through_registration(): void
    {
        $this->post('/register', [
            'name' => 'x', 'email' => 'x@example.com', 'phone' => '0511111111',
            'password' => 'secret123', 'password_confirmation' => 'secret123', 'is_admin' => 1,
        ]);

        $this->assertFalse(User::where('email', 'x@example.com')->first()->is_admin);
    }

    public function test_admin_can_log_in(): void
    {
        Mail::fake();
        $this->post('/login', ['email' => 'admin@neurocooki.test', 'password' => 'password'])->assertRedirect('/login/code');

        $code = null;
        Mail::assertSent(VerificationCodeMail::class, function ($m) use (&$code) {
            $code = $m->code;

            return true;
        });

        $this->post('/login/code', ['code' => $code])->assertRedirect('/admin/dashboard');
    }

    public function test_admin_can_change_order_status(): void
    {
        $order = Order::create([
            'name' => 'نورة', 'phone' => '0512345678', 'district' => 'الروضة', 'address' => 'x',
            'delivery_date' => now()->addDays(3), 'total' => 18, 'receipt_path' => 'receipts/a.jpg',
        ]);

        $this->actingAs($this->admin())
            ->patch("/admin/orders/{$order->code}", ['status' => 'baking'])
            ->assertRedirect();

        $this->assertSame('baking', $order->fresh()->status);
    }

    public function test_events_cannot_be_placed_under_the_details_card(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/events', [
                'number' => 20, 'symbol' => 'Tt', 'name_ar' => 'تجربة', 'name_en' => 'Test',
                'group' => 'fair', 'color' => '#123456', 'col' => 4, 'row' => 2,
            ])
            ->assertSessionHasErrors('col');

        $this->assertSame(6, Event::count());
    }

    public function test_admin_pages_render(): void
    {
        $this->actingAs($this->admin());

        foreach (['/admin/orders', '/admin/products', '/admin/events', '/admin/events/create', '/admin/reviews', '/admin/reviews/create', '/admin/sponsorships', '/admin/customers'] as $url) {
            $this->get($url)->assertOk();
        }
    }
}
