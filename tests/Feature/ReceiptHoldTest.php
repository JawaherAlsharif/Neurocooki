<?php

namespace Tests\Feature;

use App\Mail\NoticeMail;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ReceiptHoldTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private User $owner;

    private Order $order;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        $this->customer = User::firstWhere('email', 'customer@neurocooki.test');
        $this->owner = User::firstWhere('role', 'owner');

        $code = $this->actingAs($this->customer)->postJson('/orders', [
            'delivery_date' => now()->addDays(3)->toDateString(), 'name' => 'نورة', 'phone' => '0512345678',
            'district' => 'الروضة', 'address' => 'x', 'items' => json_encode([['key' => 'cl~r', 'qty' => 2]]),
            'receipt' => UploadedFile::fake()->create('r.pdf', 10, 'application/pdf'),
        ])->json('code');
        $this->order = Order::firstWhere('code', $code);
        Mail::fake();
    }

    public function test_a_receipt_problem_holds_the_order_and_tells_the_customer_why(): void
    {
        $this->actingAs($this->owner)->post("/admin/orders/{$this->order->code}/hold", [
            'hold_reason' => 'short', 'hold_note' => 'وصلنا ٢٠ ر.س',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->order->refresh();
        $this->assertSame('on_hold', $this->order->status);
        $this->assertSame('المبلغ المحوّل أقل من المجموع · وصلنا ٢٠ ر.س', $this->order->holdText('ar'));

        Mail::assertSent(NoticeMail::class, fn ($m) => $m->hasTo($this->customer->email)
            && str_contains(implode(' ', $m->lines), 'وصلنا ٢٠ ر.س')
            && str_starts_with($m->buttonUrl, 'https://wa.me/966'));

        // the customer sees the reason on the tracking page, and the admin page offers the next steps
        $this->actingAs($this->customer)->get("/account/orders/{$this->order->code}")->assertSee('وصلنا ٢٠ ر.س');
        $this->actingAs($this->owner)->get("/admin/orders/{$this->order->code}")
            ->assertSee('التحويل صحيح، كمّل الطلب')->assertSee('إلغاء الطلب');
    }

    public function test_another_reason_needs_a_note(): void
    {
        $this->actingAs($this->owner)->post("/admin/orders/{$this->order->code}/hold", ['hold_reason' => 'other'])
            ->assertSessionHasErrors('hold_note');
        $this->assertSame('pending', $this->order->fresh()->status);
    }

    public function test_once_sorted_the_order_carries_on_and_the_reason_is_cleared(): void
    {
        $this->actingAs($this->owner)->post("/admin/orders/{$this->order->code}/hold", ['hold_reason' => 'missing']);
        $this->actingAs($this->owner)->patch("/admin/orders/{$this->order->code}", ['status' => 'confirmed']);

        $this->order->refresh();
        $this->assertSame('confirmed', $this->order->status);
        $this->assertNull($this->order->hold_reason);
        Mail::assertSent(NoticeMail::class, fn ($m) => str_contains(implode(' ', $m->lines), 'تأكدنا من التحويل'));
    }

    public function test_on_hold_cannot_be_picked_without_a_reason(): void
    {
        $this->actingAs($this->owner)->patch("/admin/orders/{$this->order->code}", ['status' => 'on_hold'])
            ->assertSessionHasErrors('status');
        $this->assertSame('pending', $this->order->fresh()->status);
    }
}
