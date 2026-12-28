<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    // events from the store's Instagram highlights
    public function run(): void
    {
        $events = [
            [
                'number' => 1, 'symbol' => 'Ka', 'name_ar' => 'جامعة الملك عبدالعزيز', 'name_en' => 'King Abdulaziz University',
                'group' => 'uni', 'color' => '#4E7D5E', 'col' => 1, 'row' => 1,
                'host_ar' => 'نادي الإبداع الهندسي', 'host_en' => 'Engineering Creativity Club',
                'place_ar' => 'جامعة الملك عبدالعزيز · كلية الهندسة', 'place_en' => 'King Abdulaziz University · Faculty of Engineering',
                'served_ar' => 'كوكيز منوّع مغلّف بالحبة، وقهوة', 'served_en' => 'Assorted individually wrapped cookies, with coffee',
                'image' => 'images/events/kau.webp',
            ],
            [
                'number' => 2, 'symbol' => 'Sb', 'name_ar' => 'معرض صنع بيدي ١٩', 'name_en' => 'Made by Hand Fair 19',
                'group' => 'fair', 'color' => '#5A3153', 'col' => 8, 'row' => 1,
                'host_ar' => 'معرض صنع بيدي', 'host_en' => 'Made by Hand Fair',
                'place_ar' => 'جامعة الملك عبدالعزيز · مركز الملك فيصل للمؤتمرات', 'place_en' => 'King Abdulaziz University · King Faisal Conference Center',
                'served_ar' => 'كوكيز منوّع، وكيكات قلب بالنوتيلا', 'served_en' => 'Assorted cookies and Nutella heart cakes',
            ],
            [
                'number' => 3, 'symbol' => 'Uj', 'name_ar' => 'جامعة جدة', 'name_en' => 'University of Jeddah',
                'group' => 'uni', 'color' => '#C98A4B', 'col' => 1, 'row' => 2,
                'host_ar' => 'نادي الدرونز · هاكاثون HACKWAVE', 'host_en' => 'Drones Club · HACKWAVE hackathon',
                'place_ar' => 'جامعة جدة · كلية علوم وهندسة الحاسب (اليوم الوطني)', 'place_en' => 'University of Jeddah · College of Computer Science & Engineering (National Day)',
                'served_ar' => 'صواني كوكيز منوّع، وبوكسات نيروكوكي', 'served_en' => 'Assorted cookie trays and NeuroCookie boxes',
                'image' => 'images/events/uj.webp',
            ],
            [
                'number' => 4, 'symbol' => 'Ks', 'name_ar' => 'جامعة الملك سعود للعلوم الصحية', 'name_en' => 'King Saud bin Abdulaziz University for Health Sciences',
                'group' => 'uni', 'color' => '#B94A48', 'col' => 2, 'row' => 2,
                'host_ar' => 'نادي أرشدني', 'host_en' => 'Arshidni Club',
                'place_ar' => 'جامعة الملك سعود بن عبدالعزيز للعلوم الصحية · جدة', 'place_en' => 'King Saud bin Abdulaziz University for Health Sciences · Jeddah',
                'served_ar' => 'بوكسات كوكيز منوّع مع ستيكرات نيروكوكي', 'served_en' => 'Assorted cookie boxes with NeuroCookie stickers',
            ],
            [
                'number' => 5, 'symbol' => 'Ub', 'name_ar' => 'جامعة الأعمال والتكنولوجيا', 'name_en' => 'University of Business and Technology',
                'group' => 'uni', 'color' => '#844F3F', 'col' => 7, 'row' => 2,
                'host_ar' => 'Google Developer Group · ورشة التفكير الحاسوبي', 'host_en' => 'Google Developer Group · Computational Thinking Workshop',
                'place_ar' => 'جامعة الأعمال والتكنولوجيا · جدة', 'place_en' => 'University of Business and Technology · Jeddah',
                'served_ar' => 'صينية كوكيز منوّع مغلّف بالحبة', 'served_en' => 'A tray of assorted individually wrapped cookies',
                'held_on' => '2025-11-06',
            ],
            [
                'number' => 6, 'symbol' => 'Wd', 'name_ar' => 'فريق ورد التطوعي', 'name_en' => 'Ward Volunteer Team',
                'group' => 'team', 'color' => '#6B4A7A', 'col' => 8, 'row' => 2,
                'host_ar' => 'فريق ورد التطوعي · لقاء الإسعافات الأولية', 'host_en' => 'Ward Volunteer Team · First aid meetup',
                'place_ar' => 'جدة', 'place_en' => 'Jeddah',
                'served_ar' => 'صينية كوكيز منوّع', 'served_en' => 'A tray of assorted cookies',
            ],
        ];

        foreach ($events as $event) {
            Event::updateOrCreate(['symbol' => $event['symbol']], $event);
        }
    }
}
