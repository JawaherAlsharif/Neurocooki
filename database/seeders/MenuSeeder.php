<?php

namespace Database\Seeders;

use App\Models\Extra;
use App\Models\Product;
use Illuminate\Database\Seeder;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        // prices from the current store menu
        $products = [
            ['cl', 'classic', 'كلاسيك', 'Classic', 'كلاسيك على أصوله… متوازن وما يثقل', 'The classic, done right', 5, 9],
            ['rv', 'classic', 'ريد فيلفت', 'Red Velvet', 'يحمّر خدودك… حضور جريء', 'Bold and blushing', 5, 9],
            ['ch', 'classic', 'شوكولاته', 'Chocolate', 'على مسؤوليتك… غنية وداكنة', 'Rich, dark, at your own risk', 5, 9],
            ['mt', 'signature', 'ملتو', 'Melto', 'ملتو على نيويورك… سايح للآخر', 'New York style, gooey all the way', 9, 12],
            ['kd', 'signature', 'كندرو', 'Kindero', 'يناديك… ما يُقاوم', 'It’s calling you… irresistible', 9, 12],
            ['mb', 'signature', 'ماربل', 'Marble', 'يلعب على التباين… فاتح × داكن', 'Plays on contrast… light × dark', 9, 12],
            ['ps', 'signature', 'بستاشيو', 'Pistachio', 'يغيّر الجو… ذوق مختلف', 'A change of mood', 10, 12],
            ['br', 'signature', 'براوني', 'Brownie', 'على الثقيل… شوكولاتة كثيفة', 'Heavy-duty… dense chocolate', 10, 12],
        ];

        foreach ($products as $i => [$slug, $cat, $ar, $en, $tagAr, $tagEn, $small, $regular]) {
            Product::updateOrCreate(['slug' => $slug], [
                'category' => $cat,
                'name_ar' => $ar,
                'name_en' => $en,
                'tagline_ar' => $tagAr,
                'tagline_en' => $tagEn,
                'sizes' => [
                    ['code' => 's', 'ar' => 'صغير', 'en' => 'Small', 'price' => $small],
                    ['code' => 'r', 'ar' => 'عادي', 'en' => 'Regular', 'price' => $regular],
                ],
                'image' => "images/menu/{$slug}.webp",
                'sort' => $i + 1,
            ]);
        }

        Product::updateOrCreate(['slug' => 'nt'], [
            'category' => 'cake',
            'name_ar' => 'برج نيرو',
            'name_en' => 'Neuro Tower',
            'tagline_ar' => 'كيكة كوكيز طبقات، تشمل التزيين بالكامل',
            'tagline_en' => 'Layered cookie cake, fully decorated',
            'price' => 130,
            'image' => 'images/menu/nt.webp',
            'sort' => 9,
        ]);

        // add-ons for the Neuro Tower (from the instagram post)
        foreach ([['أعواد تزيين', 'Decor picks', 3], ['شمعة', 'Candle', 3], ['كتابة على السكر', 'Sugar lettering', 5]] as [$ar, $en, $price]) {
            Extra::updateOrCreate(['name_en' => $en], ['name_ar' => $ar, 'price' => $price, 'asks_text' => $en === 'Sugar lettering']);
        }
    }
}
