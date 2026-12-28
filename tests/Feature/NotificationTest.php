<?php

namespace Tests\Feature;

use App\Mail\NoticeMail;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Mail::fake();
        Storage::fake('local');
        $this->customer = User::firstWhere('email', 'customer@neurocooki.test');
        $this->owner = User::firstWhere('role', 'owner');
    }

    private function placeOrder(): string
    {
        return $this->actingAs($this->customer)->postJson('/orders', [
            'delivery_date' => now()->addDays(3)->toDateString(), 'name' => 'نورة', 'phone' => '0512345678',
            'district' => 'الروضة', 'address' => 'x', 'items' => json_encode([['key' => 'cl~r', 'qty' => 2]]),
            'receipt' => UploadedFile::fake()->create('r.pdf', 10, 'application/pdf'),
        ])->json('code');
    }

    public function test_a_new_order_emails_the_customer_and_the_team(): void
    {
        $code = $this->placeOrder();

        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($this->customer->email) && str_contains($m->title, $code));
        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($this->owner->email) && str_contains($m->title, 'طلب جديد'));
    }

    public function test_only_staff_who_handle_orders_hear_about_them(): void
    {
        $orders = User::factory()->create();
        $orders->forceFill(['is_admin' => true, 'role' => 'staff', 'permissions' => ['orders']])->save();
        $menu = User::factory()->create();
        $menu->forceFill(['is_admin' => true, 'role' => 'staff', 'permissions' => ['menu']])->save();

        $this->placeOrder();

        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($orders->email));
        Mail::assertNotSent(NoticeMail::class, fn ($m) => $m->hasTo($menu->email));
    }

    public function test_the_customer_is_told_when_the_status_changes(): void
    {
        $code = $this->placeOrder();

        $this->actingAs($this->owner)->patch("/admin/orders/{$code}", ['status' => 'baking']);

        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($this->customer->email) && str_contains(implode(' ', $m->lines), 'الفرن'));
    }

    public function test_saving_the_same_status_sends_nothing(): void
    {
        $code = $this->placeOrder();
        $before = count(Mail::sent(NoticeMail::class));

        $this->actingAs($this->owner)->patch("/admin/orders/{$code}", ['status' => 'pending']);

        $this->assertCount($before, Mail::sent(NoticeMail::class));
    }

    public function test_a_sponsorship_request_emails_the_team(): void
    {
        $this->postJson('/sponsorships', [
            'organization' => 'نادي الإبداع', 'contact_name' => 'سارة', 'phone' => '0555555555',
            'event_date' => now()->addWeek()->toDateString(), 'days' => 2, 'per_day' => 150,
        ])->assertCreated();

        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($this->owner->email) && str_contains($m->title, 'نادي الإبداع'));
    }
}
