<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_page_loads_in_arabic_by_default(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('من نحن');
    }

    public function test_language_can_be_switched_to_english(): void
    {
        $this->get('/lang/en')->assertRedirect();

        $this->get('/')
            ->assertOk()
            ->assertSee('dir="ltr"', false)
            ->assertSee('About');
    }

    public function test_unknown_language_returns_404(): void
    {
        $this->get('/lang/fr')->assertNotFound();
    }

    public function test_menu_and_events_come_from_the_database(): void
    {
        $nc = $this->get('/')->viewData('frontend');

        $this->assertCount(9, $nc['products']);
        $this->assertSame([5, 9], $nc['products'][0]['sizes']->pluck('p')->all());
        $this->assertCount(6, $nc['events']);
    }
}
