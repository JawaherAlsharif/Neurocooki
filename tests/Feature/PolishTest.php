<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PolishTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_wrong_link_shows_the_store_404_page(): void
    {
        $this->get('/no-such-page')
            ->assertNotFound()
            ->assertSee('الصفحة هذي ضاعت من المختبر')
            ->assertSee('رجوع للمتجر');
    }

    public function test_social_accounts_show_their_names(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()
            ->assertSee('<small dir="ltr">@neurocooki</small>', false)
            ->assertSee('https://www.tiktok.com/@neurocooki', false)
            ->assertDontSee("setting('", false);
    }

    public function test_the_home_page_has_a_link_preview(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('property="og:image"', false)
            ->assertSee('images/brand/og-ar.jpg');
    }

    public function test_sign_in_and_sign_up_link_back_to_the_store(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $page) {
            $this->get($page)->assertOk()->assertSee('رجوع للمتجر')->assertSee('data-busy', false);
        }
    }

    public function test_the_team_is_sent_to_the_panel_not_the_customer_area(): void
    {
        $this->seed(DatabaseSeeder::class);
        $owner = User::firstWhere('role', 'owner');

        $this->actingAs($owner)->get('/account/orders')->assertRedirect($owner->adminHome());
        $this->actingAs($owner)->get('/')->assertSee('href="'.route('admin.home').'"', false);
    }
}
