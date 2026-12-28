<?php

namespace Database\Seeders;

use App\Models\Package;
use App\Models\Page;
use App\Models\Setting;
use App\Models\Term;
use Illuminate\Database\Seeder;

class ContentSeeder extends Seeder
{
    public function run(): void
    {
        Setting::put([
            'announcement_ar' => 'توصيل داخل جدة · نوفر توريد للكافيهات · موثّق في معروف',
            'announcement_en' => 'Delivery in Jeddah · Café supply available · Verified on Maroof',
            'about_p1_ar' => 'لم تبدأ حكاية نيروكوكي بفكرة إنشاء متجر للكوكيز، بل بدأت من شغفين مختلفين، جمعهما شيء واحد: الفضول. عالم الأحياء والعلاقة بين الدماغ والأعصاب ومشاعرنا، والكوكيز اللي كانت هواية أعود لها كلما أردت أن أبتعد قليلًا عن انشغالاتي.',
            'about_p1_en' => 'NeuroCookie began with curiosity: biology, how our brains shape what we feel, and baking cookies whenever I needed a break.',
            'about_p2_ar' => 'ومن هنا وُلد الاسم: لم يكن مجرد دمج لكلمتين، بل انعكاسًا لفكرة أردت أن أترجمها إلى شيء ملموس.',
            'about_p2_en' => 'Neuro + Cookie: an idea I wanted to hold in my hands.',
            'about_quote_ar' => 'ربما لا نستطيع تغيير يومك بالكامل، لكن يمكننا أن نكون ألطف تفاصيله.',
            'about_quote_en' => 'We can’t change your whole day, but we can be its sweetest part.',
            'delivery_note_ar' => 'لا يتوفر استلام، فقط توصيل. والرسوم تختلف حسب الحي، والتوصيل حسب مسار المندوب.',
            'delivery_note_en' => 'Delivery only; fee depends on your district.',
            'whatsapp' => '0500286195',
            'instagram' => 'neurocooki',
            'tiktok' => 'neurocooki',
            'x' => 'neurocooki',
            'email' => 'neurocooki@gmail.com',
            'linktree' => 'Neurocooki',
            'bank_name' => '',
            'bank_holder' => '',
            'bank_iban' => '',
            'notice_days' => '2',
            'deposit_percent' => '50',
            'accepting_orders' => '1',
        ]);

        $pages = [
            [
                'slug' => 'delivery', 'eyebrow' => 'DELIVERY',
                'title_ar' => 'توصيل نيروكوكي', 'title_en' => 'NeuroCookie delivery',
                'items_ar' => "موقعنا جدة\nلا يتوفر استلام | فقط توصيل.\nرسوم التوصيل داخل جدة | تختلف حسب الحي.",
                'items_en' => "We’re in Jeddah\nNo pickup | delivery only.\nDelivery fees in Jeddah | vary by district.",
                'notes_title_ar' => 'ملاحظات مهمة', 'notes_title_en' => 'Important notes',
                'notes_ar' => "يُرجى الطلب قبل يومين على الأقل.\nيتم اعتماد الطلب بعد التحويل.\nيتم التوصيل وفقاً لمسار المندوب.",
                'notes_en' => "Please order at least 2 days ahead.\nOrders are approved after the transfer.\nDelivery follows the courier’s route.",
            ],
            [
                'slug' => 'ordering', 'eyebrow' => 'ORDERING',
                'title_ar' => 'الطلب في نيروكوكي', 'title_en' => 'Ordering at NeuroCookie',
                'intro_ar' => 'خطوات الطلب من الموقع', 'intro_en' => 'How to order on the site',
                'items_ar' => "سوّ حساب | وفعّله بالرمز اللي يوصلك على الإيميل.\nاختر عيّناتك | الحجم والعدد والنوع.\nحدد تاريخ التوصيل والعنوان | داخل جدة.\nحوّل المبلغ | وارفع الإيصال.\nتابع طلبك | من صفحة طلباتي.",
                'items_en' => "Create an account | and verify it with the code we email you.\nPick your specimens | size, quantity and type.\nChoose a delivery date and address | in Jeddah.\nMake the transfer | and upload the receipt.\nTrack your order | from My orders.",
                'notes_title_ar' => 'ملاحظات مهمة', 'notes_title_en' => 'Important notes',
                'notes_ar' => "يُرجى الطلب قبل يومين على الأقل.\nيتم اعتماد الطلب بعد التحويل.",
                'notes_en' => "Please order at least 2 days ahead.\nOrders are approved after the transfer.",
            ],
            [
                'slug' => 'allergens', 'eyebrow' => 'ALLERGENS',
                'title_ar' => 'مسببات الحساسية', 'title_en' => 'Allergens',
                'items_ar' => "الدقيق | يحتوي على قمح (غلوتين).\nالبيض | مسبب شائع للحساسية.\nالزبدة والشوكولاتة والحليب والبيضاء والكندر ونوتيلا والكراميل | كلها فيها حليب ومشتقاته.\nالفستق وكريمة الفستق | فيها مكسرات (فستق حلبي).\nنوتيلا | فيها بندق (Hazelnut) + حليب + صويا.\nكل أنواع الشوكولاتة تقريباً | فيها صويا ليسيثين (Soy Lecithin) كمستحلب.",
                'items_en' => "Flour | contains wheat (gluten).\nEggs | a common allergen.\nButter, chocolate, milk, white chocolate, Kinder, Nutella and caramel | all contain milk and dairy.\nPistachio and pistachio cream | contain nuts (pistachio).\nNutella | contains hazelnut + milk + soy.\nAlmost all chocolate | contains soy lecithin as an emulsifier.",
                'notes_title_ar' => 'عندك حساسية؟', 'notes_title_en' => 'Have an allergy?',
                'notes_ar' => 'كلمنا قبل الطلب عشان نتأكد من النكهة المناسبة لك.',
                'notes_en' => 'Message us first and we’ll pick a safe flavour.',
            ],
        ];
        foreach ($pages as $page) {
            Page::updateOrCreate(['slug' => $page['slug']], $page);
        }

        $requirements_ar = "تصوير الكوكيز أثناء الفعالية\nظهور الكوكيز وشعار المتجر بشكل واضح في التغطية\nذكر اسم المتجر والإشارة إلى حسابه\nإرسال التغطية التسويقية للمتجر بعد نشرها";
        $requirements_en = "Photograph the cookies during the event\nShow the cookies and our logo clearly in the coverage\nMention the store and tag its account\nSend us the marketing coverage once it’s published";

        Package::updateOrCreate(['eyebrow' => 'SMALL PACKAGE'], [
            'name_ar' => 'الباقة الصغرى', 'name_en' => 'Small package',
            'min_qty' => 100, 'max_qty' => 200, 'price_classic' => 4, 'price_filled' => 8,
            'flavors_ar' => 'حتى ٣ نكهات كلاسيك + نوع واحد بحشوة', 'flavors_en' => 'Up to 3 classic flavours + 1 filled',
            'serving_ar' => 'علب بكج مخصصة بهوية المتجر', 'serving_en' => 'Custom packs with store branding',
            'highlights_ar' => "حتى ٣ نكهات كلاسيك + نوع بحشوة\nعلب بهوية المتجر", 'highlights_en' => "Up to 3 classic flavours + 1 filled\nBranded boxes",
            'requirements_ar' => $requirements_ar, 'requirements_en' => $requirements_en,
            'color' => '#E7A35A', 'sort' => 1,
        ]);

        Package::updateOrCreate(['eyebrow' => 'MEDIUM PACKAGE'], [
            'name_ar' => 'الباقة المتوسطة', 'name_en' => 'Medium package',
            'min_qty' => 250, 'max_qty' => 500, 'price_classic' => 3, 'price_filled' => 5,
            'flavors_ar' => 'حتى ٣ نكهات كلاسيك + أربع أنواع بحشوة', 'flavors_en' => 'Up to 3 classic flavours + 4 filled',
            'serving_ar' => 'الاختيار بين علبة بهوية المتجر الخاصة أو صينية تقديم بيضاء', 'serving_en' => 'Choice of a branded box or a white serving tray',
            'bonus_ar' => 'دلّة قهوة واحدة مجانية، وإضافة أخرى حسب سعرها', 'bonus_en' => 'One free coffee dallah; extra ones at their price',
            'highlights_ar' => "حتى ٣ كلاسيك + أربع أنواع بحشوة\nعلبة أو صينية تقديم\nدلّة قهوة مجانية", 'highlights_en' => "Up to 3 classic + 4 filled\nBox or serving tray\nFree coffee dallah",
            'requirements_ar' => $requirements_ar."\nالترويج لحساب المتجر ودعوة الحضور لمتابعته، مع توفير QR Code للحساب واستخدامه في الفعالية",
            'requirements_en' => $requirements_en."\nPromote our account at the event with a QR code",
            'color' => '#B07A52', 'is_featured' => true, 'sort' => 2,
        ]);

        if (Term::exists()) {
            return;
        }

        $terms = [
            ['الحد الأدنى لطلبات الرعاية', 'Minimum sponsorship order',
                'يبدأ التنفيذ من ١٠٠ كوكيز كحد أدنى للطلب الواحد. أي طلب يقل عن ١٠٠ كوكيز لا يُعتبر طلب رعاية، ويُحتسب كطلب عادي وفق الأسعار الأساسية للمتجر.',
                'Sponsorship starts at 100 cookies per order. Anything under 100 is a regular order at store prices.'],
            ['احتساب كمية الرعاية', 'How the package is decided',
                'يُحتسب تصنيف الباقة بناءً على إجمالي عدد الكوكيز المطلوب للفعالية، ويُحدد عدد الكوكيز المقدّم في اليوم الواحد. مثال: يومين × ٢٠٠ = ٤٠٠ ← المتوسطة، ويومين × ١٠٠ = ٢٠٠ ← الصغرى.',
                'The package depends on the total cookies for the event, and the daily amount is agreed. Example: 2 days × 200 = 400 → Medium; 2 days × 100 = 200 → Small.'],
            ['أسعار الرعاية', 'Sponsorship prices',
                'أسعار مخفّضة عن الأسعار الأساسية، وتُقدَّم مقابل التزام الجهة بمتطلبات الرعاية والتسويق المتفق عليها.',
                'Prices are discounted from store prices in return for meeting the agreed sponsorship and marketing requirements.'],
            ['التوصيل', 'Delivery',
                'التوصيل غير مشمول ضمن أسعار الباقات، وتُحسب رسومه بشكل منفصل حسب الحي والمندوب. لا يتوفر استلام من المتجر، وجميع طلبات الرعاية تُسلَّم بالتوصيل.',
                'Delivery isn’t included and is charged separately by district and courier. There’s no pickup; all sponsorship orders are delivered.'],
            ['مدة إرسال التغطية', 'Coverage deadline',
                'تلتزم الجهة بإرسال التغطية التسويقية للمتجر خلال ٤٨ ساعة من انتهاء الفعالية، ما لم يُتفق مسبقاً على مدة مختلفة.',
                'The organiser sends the marketing coverage within 48 hours of the event, unless agreed otherwise.'],
            ['عدم الالتزام بالمتطلبات', 'If requirements aren’t met',
                'في حال عدم تنفيذ أي من متطلبات الرعاية أو عدم إرسال التغطية خلال المدة المحددة، يُلغى الخصم ويصبح سعر الرعاية مستحقاً على الجهة، ويتم إشعارها بفرق السعر ومنحها مدة لتسويته. وعند عدم التسوية تُعتبر الجهة غير مؤهلة لأسعار الرعاية مستقبلاً.',
                'If a requirement isn’t met or coverage isn’t sent on time, the discount is cancelled and the price difference is due. Unsettled differences make the organiser ineligible for future sponsorship prices.'],
            ['العربون وتأكيد الطلب', 'Deposit and confirmation',
                'يُؤكَّد الطلب بعد دفع عربون ٥٠٪ من إجمالي المبلغ المتفق عليه، ويُخصم من قيمة الطلب. دفع العربون يُعد موافقة على الطلب.',
                'The order is confirmed after a 50% deposit, deducted from the total. Paying the deposit means accepting the order.'],
            ['السداد', 'Payment',
                'يُسدَّد المبلغ المتبقي قبل موعد تسليم الطلب، ولا يُسلَّم الطلب قبل استكمال المبلغ المستحق.',
                'The balance is paid before delivery; orders aren’t delivered until fully paid.'],
            ['اعتماد الطلب', 'Order approval',
                'تأكيد الطلب أو الموافقة على عرض السعر موافقة على: قيمة الطلب، قيمة الخصم، تفاصيل الطلب (العدد، النكهات، طريقة التقديم، رسوم التوصيل)، متطلبات الرعاية، وشروط السداد والإلغاء.',
                'Confirming the order or quote means agreeing to the price, discount, details (quantity, flavours, serving, delivery fee), requirements, and payment and cancellation terms.'],
            ['تعديل أو إلغاء المتطلبات', 'Changing requirements',
                'إذا تعذر على الجهة تنفيذ أي من المتطلبات المتفق عليها، يجب إبلاغ المتجر قبل الفعالية بـ ٤ أيام أو أسبوع على الأقل، ولا يُعتمد أي تعديل ما لم يُتفق عليه بين الطرفين.',
                'If a requirement can’t be met, tell us 4 days to a week before the event. Changes only apply once both sides agree.'],
            ['إلغاء الطلب', 'Cancellation',
                'عند رغبة الجهة في إلغاء الطلب، يجب إبلاغ المتجر قبل موعد الفعالية بـ ٤ أيام أو أسبوع على الأقل.',
                'To cancel, tell us 4 days to a week before the event.'],
        ];
        foreach ($terms as $i => [$tar, $ten, $bar, $ben]) {
            Term::create(['title_ar' => $tar, 'title_en' => $ten, 'body_ar' => $bar, 'body_en' => $ben, 'sort' => $i + 1]);
        }
    }
}
