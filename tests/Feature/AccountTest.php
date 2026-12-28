<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        $this->customer = User::where('email', 'customer@neurocooki.test')->first();
    }

    private function orderFor(User $user, string $status = 'baking'): Order
    {
        $order = $user->orders()->create([
            'name' => $user->name, 'phone' => '0512345678', 'district' => 'الروضة', 'address' => 'x',
            'delivery_date' => now()->addDays(3), 'total' => 18, 'receipt_path' => 'receipts/a.jpg', 'status' => $status,
        ]);
        $order->items()->create([
            'product_id' => Product::where('slug', 'cl')->value('id'),
            'name' => 'كلاسيك', 'size' => 'عادي', 'size_code' => 'r', 'quantity' => 2, 'unit_price' => 9,
        ]);

        return $order;
    }

    public function test_customer_sees_only_their_own_orders(): void
    {
        $mine = $this->orderFor($this->customer);
        $other = $this->orderFor(User::factory()->create());

        $this->actingAs($this->customer)->get('/account/orders')
            ->assertOk()->assertSee($mine->code)->assertDontSee($other->code);

        $this->actingAs($this->customer)->get("/account/orders/{$other->code}")->assertNotFound();
    }

    public function test_tracking_page_shows_the_current_step(): void
    {
        $order = $this->orderFor($this->customer, 'out_for_delivery');

        $this->actingAs($this->customer)->get("/account/orders/{$order->code}")
            ->assertOk()->assertSee('مع المندوب')->assertSee('class="now"', false);
    }

    public function test_reorder_returns_cart_keys_and_skips_hidden_products(): void
    {
        $order = $this->orderFor($this->customer);

        $this->actingAs($this->customer)->getJson("/account/orders/{$order->code}/reorder")
            ->assertOk()->assertExactJson(['items' => [['key' => 'cl~r', 'qty' => 2]]]);

        Product::where('slug', 'cl')->update(['is_active' => false]);

        $this->actingAs($this->customer)->getJson("/account/orders/{$order->code}/reorder")
            ->assertExactJson(['items' => []]);
    }

    public function test_addresses_can_be_managed_but_only_by_their_owner(): void
    {
        $this->actingAs($this->customer)->post('/account/addresses', [
            'label' => 'الدوام', 'district' => 'الشاطئ', 'address' => 'برج ١', 'is_default' => 1,
        ])->assertRedirect();

        $this->assertSame(1, $this->customer->addresses()->where('is_default', true)->count());
        $this->assertSame('الدوام', $this->customer->addresses()->where('is_default', true)->value('label'));

        $address = $this->customer->addresses()->first();
        $intruder = User::factory()->create();
        $this->actingAs($intruder)->delete("/account/addresses/{$address->id}")->assertNotFound();
    }

    public function test_changing_email_requires_verifying_it_again(): void
    {
        Mail::fake();

        $this->actingAs($this->customer)->put('/account/profile', [
            'name' => 'نورة', 'phone' => '0512345678', 'email' => 'new@example.com',
        ])->assertRedirect('/verify-email');

        $this->assertNull($this->customer->fresh()->email_verified_at);
    }

    public function test_home_page_passes_the_signed_in_customer_to_checkout(): void
    {
        $nc = $this->actingAs($this->customer)->get('/')->viewData('frontend');

        $this->assertSame('0512345678', $nc['user']['phone']);
        $this->assertCount(1, $nc['user']['addresses']);
    }

    public function test_customer_can_search_filter_and_sort_their_orders(): void
    {
        $cheap = $this->orderFor($this->customer, 'delivered');
        $cheap->update(['total' => 10, 'created_at' => now()->subDays(5)]);
        $pricey = $this->orderFor($this->customer, 'baking');
        $pricey->update(['total' => 300]);

        $this->actingAs($this->customer)->get('/account/orders?sort=oldest')
            ->assertSeeInOrder([$cheap->code, $pricey->code]);
        $this->actingAs($this->customer)->get('/account/orders?sort=total_high')
            ->assertSeeInOrder([$pricey->code, $cheap->code]);
        $this->actingAs($this->customer)->get('/account/orders?status=delivered')
            ->assertSee($cheap->code)->assertDontSee($pricey->code);
        $this->actingAs($this->customer)->get('/account/orders?q='.strtolower(substr($pricey->code, 3)))
            ->assertSee($pricey->code)->assertDontSee($cheap->code);
    }
}
