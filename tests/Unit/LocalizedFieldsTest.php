<?php

namespace Tests\Unit;

use App\Models\Product;
use Tests\TestCase;

class LocalizedFieldsTest extends TestCase
{
    public function test_it_picks_the_field_for_the_current_locale(): void
    {
        $product = new Product(['name_ar' => 'كلاسيك', 'name_en' => 'Classic']);

        app()->setLocale('ar');
        $this->assertSame('كلاسيك', $product->t('name'));

        app()->setLocale('en');
        $this->assertSame('Classic', $product->t('name'));
    }

    public function test_it_falls_back_to_arabic_when_english_is_empty(): void
    {
        app()->setLocale('en');

        $this->assertSame('كلاسيك', (new Product(['name_ar' => 'كلاسيك']))->t('name'));
    }

    public function test_cookie_prices_follow_the_size(): void
    {
        $cookie = new Product(['sizes' => [
            ['code' => 's', 'ar' => 'صغير', 'en' => 'Small', 'price' => 5],
            ['code' => 'm', 'ar' => 'وسط', 'en' => 'Medium', 'price' => 7],
            ['code' => 'l', 'ar' => 'كبير', 'en' => 'Large', 'price' => 9],
        ]]);
        $cake = new Product(['price' => 130]);

        $this->assertSame(5, $cookie->priceFor('s'));
        $this->assertSame(7, $cookie->priceFor('m'));
        $this->assertSame(9, $cookie->priceFor('l'));
        $this->assertNull($cookie->priceFor('xl'));
        $this->assertSame(5, $cookie->lowestPrice());
        $this->assertSame(130, $cake->priceFor(null));
    }
}
