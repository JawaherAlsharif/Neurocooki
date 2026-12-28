<?php

namespace Database\Seeders;

use App\Models\Review;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    // sample board content, replace from the admin panel
    public function run(): void
    {
        $survey = ['من استبيان آرائكم', 'from our customer survey'];

        $items = [
            ['photo', 'لما منتجاتنا تصير جزء من الذكرى', 'When our treats become part of the memory', null, 'images/events/heart.webp', '#FFFFFF'],
            ['message', 'الكوكيز طعمه يبرد الخاطر، يقرمش بلساني وبعدها يذوب كذا بهدوء', 'Crunchy first, then it slowly melts. Pure comfort.', $survey, null, '#FFE07A'],
            ['message', 'القوام ممتاز ومرره طعم', 'Perfect texture, so tasty', $survey, null, '#D1DDD1'],
            ['photo', 'الدفعة الثانية في صنع بيدي ١٩', 'Second batch at Made by Hand 19', null, 'images/events/sb.webp', '#FFFFFF'],
            ['message', 'لذيذ تبارك الله، والتشوكلت اللي بالكوكيز جودة', 'Delicious, and the chocolate is top quality', $survey, null, '#FFCEA2'],
            ['message', 'من أجمل الأماكن للكوكيز، وبإذن الله بيصير أفضل مكان يبيع كوكيز بالسعودية', 'One of the best cookie spots, soon the best in Saudi', $survey, null, '#FFFFFF'],
            ['message', 'لذيذ جداً.. تسلم يد الحلوة 🤎', 'So delicious, bless the baker’s hands 🤎', $survey, null, '#E3D3EA'],
            ['message', 'بعض الكوكيز طعمه خيال، وبعضه تحفة، وبعضه رهيب', 'Some are unreal, some amazing, some incredible', $survey, null, '#FFE07A'],
        ];

        foreach ($items as $i => [$type, $ar, $en, $source, $image, $color]) {
            Review::updateOrCreate(['body_ar' => $ar], [
                'type' => $type,
                'body_en' => $en,
                'source_ar' => $source[0] ?? null,
                'source_en' => $source[1] ?? null,
                'image' => $image,
                'color' => $color,
                'sort' => $i + 1,
            ]);
        }
    }
}
