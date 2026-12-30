<?php

namespace Tests\Feature;

use App\Models\Extra;
use App\Models\Order;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrderTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
        $this->customer = User::where('email', 'customer@neurocooki.test')->first();
    }

    private User $customer;

    private function payload(array $override = []): array
    {
        return array_merge([
            'delivery_date' => now()->addDays(3)->toDateString(),
            'name' => 'نورة',
            'phone' => '0512345678',
            'district' => 'الروضة',
            'address' => 'شارع الأمير سلطان',
            'items' => json_encode([
                ['key' => 'cl~r', 'qty' => 2],
                ['key' => 'nt', 'qty' => 1],
                // ids are not always 1 (Postgres keeps counting between tests)
                ['key' => 'x'.Extra::orderBy('id')->value('id'), 'qty' => 1],
            ]),
            'receipt' => UploadedFile::fake()->create('receipt.pdf', 120, 'application/pdf'),
        ], $override);
    }

    public function test_order_is_saved_with_prices_from_the_database(): void
    {
        $response = $this->actingAs($this->customer)->postJson('/orders', $this->payload());

        $response->assertCreated()->assertJsonStructure(['code', 'total']);

        $order = Order::with('items')->first();
        $this->assertSame($this->customer->id, $order->user_id);
        $this->assertSame(9 * 2 + 130 + 3, $order->total);
        $this->assertCount(3, $order->items);
        $this->assertMatchesRegularExpression('/^NC-[A-Z0-9]{5}$/', $order->code);
        Storage::disk('local')->assertExists($order->receipt_path);
    }

    public function test_sugar_lettering_needs_short_words_and_keeps_them(): void
    {
        $lettering = Extra::firstWhere('name_en', 'Sugar lettering');
        $items = fn (array $row) => json_encode([['key' => 'nt', 'qty' => 1], ['key' => 'x'.$lettering->id, 'qty' => 1] + $row]);

        // no words, or too many
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => $items([])]))
            ->assertJsonValidationErrors(['items' => 'اكتب الكلام اللي تبيه على الكيكة']);
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => $items(['note' => str_repeat('a', 26)])]))
            ->assertJsonValidationErrors('items');

        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => $items(['note' => ' Happy Birthday <b>'])]))
            ->assertCreated();
        $this->assertSame('Happy Birthday', Order::first()->items->firstWhere('extra_id', $lettering->id)->note);
    }

    public function test_a_cake_and_its_add_ons_are_kept_together(): void
    {
        $lettering = Extra::firstWhere('name_en', 'Sugar lettering');
        $other = Extra::where('id', '!=', $lettering->id)->first();
        $items = json_encode([
            ['key' => 'cl~r', 'qty' => 1],
            ['key' => 'nt', 'qty' => 2, 'g' => 1],
            ['key' => 'x'.$lettering->id, 'qty' => 2, 'g' => 1, 'note' => 'Happy Birthday'],
            ['key' => 'x'.$other->id, 'qty' => 2, 'g' => 1],
        ]);

        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => $items]))->assertCreated();

        $groups = Order::first()->itemGroups();
        $this->assertCount(2, $groups);
        $this->assertSame(['nt', null, null], $groups[1]->map(fn ($i) => $i->product?->slug)->all());
        $this->assertSame('Happy Birthday', $groups[1][1]->note);

        // ordering again brings the group back
        $this->assertSame([1, 1, 1], collect(Order::first()->reorderItems())->where('g', 1)->pluck('g')->all());
    }

    public function test_receipt_is_required(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['receipt' => null]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('receipt');
    }

    public function test_delivery_needs_two_days_notice(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['delivery_date' => now()->addDay()->toDateString()]))
            ->assertJsonValidationErrors('delivery_date');
    }

    public function test_phone_must_be_a_saudi_mobile(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['phone' => '123']))
            ->assertJsonValidationErrors('phone');
    }

    public function test_unknown_or_tampered_items_are_rejected(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => json_encode([['key' => 'fake', 'qty' => 1]])]))
            ->assertJsonValidationErrors('items');

        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => json_encode([['key' => 'cl~xl', 'qty' => 1]])]))
            ->assertJsonValidationErrors('items');

        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['items' => json_encode([['key' => 'cl~r', 'qty' => 0]])]))
            ->assertJsonValidationErrors('items');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_guests_cannot_order(): void
    {
        $this->postJson('/orders', $this->payload())->assertUnauthorized();
        $this->get('/checkout')->assertRedirect('/login');
    }

    public function test_unverified_customers_cannot_order(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->postJson('/orders', $this->payload())->assertForbidden();
    }

    public function test_address_can_be_saved_with_the_order(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload([
            'district' => 'الشاطئ', 'address' => 'شارع جديد', 'save_address' => 1,
        ]))->assertCreated();

        $this->assertTrue($this->customer->addresses()->where('district', 'الشاطئ')->exists());
    }

    public function test_delivery_cannot_be_years_away(): void
    {
        $this->actingAs($this->customer)->postJson('/orders', $this->payload(['delivery_date' => '2222-02-22']))
            ->assertJsonValidationErrors('delivery_date');
    }
}
