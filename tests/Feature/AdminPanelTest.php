<?php

namespace Tests\Feature;

use App\Mail\StaffInviteMail;
use App\Models\Order;
use App\Models\Package;
use App\Models\Page;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
        $this->owner = User::where('role', 'owner')->first();
    }

    private function staff(array $permissions): User
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => true, 'role' => 'staff', 'permissions' => $permissions])->save();

        return $user;
    }

    private function order(string $status = 'delivered', int $total = 50): Order
    {
        $order = User::factory()->create()->orders()->create([
            'name' => 'نورة', 'phone' => '0512345678', 'district' => 'الروضة', 'address' => 'x',
            'delivery_date' => now()->addDays(3), 'total' => $total, 'receipt_path' => 'r.jpg', 'status' => $status,
        ]);
        $order->items()->create(['name' => 'كلاسيك', 'size' => 'عادي', 'size_code' => 'r', 'quantity' => 5, 'unit_price' => 10]);

        return $order;
    }

    public function test_every_admin_page_opens_for_the_owner(): void
    {
        $this->order();
        $this->actingAs($this->owner);

        foreach ([
            '/admin/dashboard', '/admin/dashboard?period=today', '/admin/dashboard?period=year',
            '/admin/dashboard?period=custom&from=2026-01-01&to=2026-02-01', '/admin/reports',
            '/admin/orders', '/admin/customers', '/admin/products', '/admin/products/create',
            '/admin/packages', '/admin/packages/create', '/admin/terms', '/admin/pages', '/admin/settings',
            '/admin/team', '/admin/sponsorships', '/admin/events', '/admin/reviews',
        ] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_the_panel_switches_to_english(): void
    {
        $order = $this->order();
        $this->actingAs($this->owner)->withSession(['locale' => 'en']);

        $this->get('/admin/dashboard')->assertOk()
            ->assertSee('dir="ltr"', false)->assertSee('Dashboard')->assertSee('Sales and orders')->assertDontSee('لوحة المعلومات');
        $this->get('/admin/orders/'.$order->code)->assertOk()->assertSee('Change status manually');
        $this->get('/admin/settings')->assertOk()->assertSee('Save settings');
    }

    public function test_dashboard_numbers_skip_cancelled_orders(): void
    {
        $this->order('delivered', 100);
        $this->order('cancelled', 999);

        $kpis = $this->actingAs($this->owner)->get('/admin/dashboard?period=today')->viewData('kpis');

        $this->assertSame(100, $kpis['revenue']['value']);
        $this->assertSame(1, $kpis['orders']['value']);
    }

    public function test_reports_export_a_csv(): void
    {
        $order = $this->order();

        $response = $this->actingAs($this->owner)->get('/admin/reports/export/orders?period=today');

        $response->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $this->assertStringContainsString($order->code, $response->streamedContent());
    }

    public function test_staff_only_reach_the_sections_they_were_given(): void
    {
        $staff = $this->staff(['orders']);

        $this->actingAs($staff)->get('/admin/orders')->assertOk();
        $this->actingAs($staff)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($staff)->get('/admin/settings')->assertForbidden();
        $this->actingAs($staff)->get('/admin/team')->assertForbidden();

        // and land on their first allowed page
        $this->actingAs($staff)->get('/admin')->assertRedirect('/admin/orders');
    }

    public function test_owner_can_invite_staff_by_email(): void
    {
        Mail::fake();

        $this->actingAs($this->owner)->post('/admin/team', [
            'name' => 'ريم', 'email' => 'reem@example.com', 'permissions' => ['orders', 'menu'],
        ])->assertSessionHas('status');

        $reem = User::firstWhere('email', 'reem@example.com');
        $this->assertTrue($reem->is_admin);
        $this->assertTrue($reem->canManage('menu'));
        $this->assertFalse($reem->canManage('settings'));
        Mail::assertSent(StaffInviteMail::class, fn ($m) => str_contains($m->url, 'reset-password'));
    }

    public function test_staff_cannot_manage_the_team_and_the_owner_cannot_be_removed(): void
    {
        $staff = $this->staff(['orders', 'settings']);

        $this->actingAs($staff)->post('/admin/team', ['name' => 'x', 'email' => 'x@x.com', 'permissions' => ['orders']])->assertForbidden();
        $this->actingAs($this->owner)->delete("/admin/team/{$this->owner->id}")->assertForbidden();
    }

    public function test_menu_products_can_be_added_and_deleted(): void
    {
        Storage::fake('public');

        $this->actingAs($this->owner)->post('/admin/products', [
            'name_ar' => 'لوتس', 'name_en' => 'Lotus', 'slug' => 'lotus', 'category' => 'signature',
            'pricing' => 'sizes', 'sort' => 20, 'is_active' => 1,
            'sizes' => [['ar' => 'صغير', 'en' => 'Small', 'price' => 8], ['ar' => 'وسط', 'price' => 10], ['ar' => 'كبير', 'en' => 'Large', 'price' => 13]],
            'image_file' => UploadedFile::fake()->create('lotus.png', 50, 'image/png'),
        ])->assertRedirect('/admin/products');

        $lotus = Product::firstWhere('slug', 'lotus');
        $this->assertCount(3, $lotus->sizes);
        $this->assertSame(10, $lotus->priceFor($lotus->sizes[1]['code']));
        $this->assertSame('وسط', $lotus->sizes[1]['en']); // falls back to the arabic name
        $this->assertNull($lotus->price);

        // it shows up on the storefront menu
        $menu = collect($this->get('/')->viewData('frontend')['products']);
        $this->assertTrue($menu->contains('id', 'lotus'));

        $this->actingAs($this->owner)->delete("/admin/products/{$lotus->id}")->assertRedirect();
        $this->assertModelMissing($lotus);
    }

    public function test_a_single_price_product_saves_even_with_empty_size_rows(): void
    {
        Storage::fake('public');

        // the form still sends the hidden, empty size rows; the short code is left empty
        $this->actingAs($this->owner)->post('/admin/products', [
            'name_ar' => 'ميني كوكيز', 'name_en' => 'Mini Cookies', 'slug' => '', 'category' => 'classic',
            'pricing' => 'single', 'price' => 2, 'sort' => 10, 'is_active' => 1,
            'sizes' => [['ar' => '', 'en' => '', 'price' => '']],
            'image_file' => UploadedFile::fake()->create('mini.png', 50, 'image/png'),
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/products');

        $mini = Product::firstWhere('name_en', 'Mini Cookies');
        $this->assertSame('mini_cookies', $mini->slug);
        $this->assertSame(2, $mini->price);
        $this->assertNull($mini->sizes);
    }

    public function test_form_errors_are_written_in_arabic(): void
    {
        $this->actingAs($this->owner)->from('/admin/products/create')
            ->post('/admin/products', ['pricing' => 'single'])
            ->assertSessionHasErrors(['name_ar' => 'الاسم بالعربي مطلوب.', 'price' => 'السعر مطلوب.']);
    }

    public function test_packages_cannot_overlap(): void
    {
        $this->actingAs($this->owner)->post('/admin/packages', [
            'name_ar' => 'كبيرة', 'name_en' => 'Large', 'eyebrow' => 'LARGE', 'min_qty' => 450, 'max_qty' => 900,
            'price_classic' => 2.5, 'price_filled' => 4, 'color' => '#123456', 'is_active' => 1,
        ])->assertSessionHasErrors('min_qty');

        $this->actingAs($this->owner)->post('/admin/packages', [
            'name_ar' => 'كبيرة', 'name_en' => 'Large', 'eyebrow' => 'LARGE', 'min_qty' => 501, 'max_qty' => 1000,
            'price_classic' => 2.5, 'price_filled' => 4, 'color' => '#123456', 'is_active' => 1,
        ])->assertRedirect('/admin/packages');

        $this->assertSame('كبيرة', Package::classify(800)[1]->name_ar);
    }

    public function test_settings_change_the_storefront(): void
    {
        $this->actingAs($this->owner)->put('/admin/settings', [
            'accepting_orders' => 0, 'notice_days' => 3, 'deposit_percent' => 30,
            'announcement_ar' => 'عروض العيد بدأت', 'about_p1_ar' => 'قصتنا', 'whatsapp' => '0511111111',
            'bank_iban' => 'sa0380000000608010167519',
        ])->assertSessionHas('status');

        $this->assertSame('SA0380000000608010167519', Setting::get('bank_iban'));

        $page = $this->get('/');
        $page->assertSee('عروض العيد بدأت');
        $nc = $page->viewData('frontend');
        $this->assertFalse($nc['settings']['accepting']);
        $this->assertSame(3, $nc['settings']['noticeDays']);
        $this->assertSame('966511111111', $nc['settings']['wa']);
    }

    public function test_orders_are_refused_while_the_store_is_closed(): void
    {
        Setting::put(['accepting_orders' => '0']);
        $customer = User::firstWhere('email', 'customer@neurocooki.test');

        $this->actingAs($customer)->postJson('/orders', [
            'delivery_date' => now()->addDays(3)->toDateString(), 'name' => 'n', 'phone' => '0512345678',
            'district' => 'x', 'address' => 'x', 'items' => json_encode([['key' => 'cl~r', 'qty' => 1]]),
            'receipt' => UploadedFile::fake()->create('r.pdf', 10, 'application/pdf'),
        ])->assertStatus(422);
    }

    public function test_policy_pages_and_terms_are_editable(): void
    {
        $page = Page::firstWhere('slug', 'delivery');

        $this->actingAs($this->owner)->put("/admin/pages/{$page->id}", [
            'title_ar' => 'التوصيل', 'title_en' => 'Delivery', 'items_ar' => 'نوصل لكل جدة | حتى أبحر',
        ])->assertRedirect();

        $this->get('/')->assertSee('حتى أبحر');

        $this->actingAs($this->owner)->post('/admin/terms', [
            'title_ar' => 'بند جديد', 'title_en' => 'New', 'body_ar' => 'نص', 'body_en' => 'text',
        ]);
        $this->assertContains(['بند جديد', 'نص'], $this->get('/')->viewData('frontend')['terms']->all());
    }

    public function test_admin_orders_can_be_sorted(): void
    {
        $old = $this->order('delivered', 20);
        $old->update(['created_at' => now()->subDays(3)]);
        $big = $this->order('pending', 900);

        $this->actingAs($this->owner)->get('/admin/orders?sort=oldest')->assertSeeInOrder([$old->code, $big->code]);
        $this->actingAs($this->owner)->get('/admin/orders?sort=total_high')->assertSeeInOrder([$big->code, $old->code]);
    }
}
