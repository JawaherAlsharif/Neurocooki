<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Extra;
use App\Models\Package;
use App\Models\Page;
use App\Models\Product;
use App\Models\Review;
use App\Models\Setting;
use App\Models\Term;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $locale = app()->getLocale();
        $packages = Package::active()->orderBy('sort')->get();
        $terms = Term::orderBy('sort')->get();

        // everything the front-end script needs, in one object
        $frontend = [
            'locale' => $locale,
            'csrf' => csrf_token(),
            'routes' => [
                'order' => route('orders.store'),
                'sponsor' => route('sponsorships.store'),
                'checkout' => route('checkout'),
            ],
            'user' => auth()->user()?->toCheckout(),
            'packages' => $packages->sortBy('min_qty')->map->toFront()->values(),
            'terms' => $terms->map(fn ($t) => [$t->t('title'), $t->t('body')])->values(),
            'settings' => [
                'noticeDays' => (int) setting('notice_days', '2'),
                'deposit' => (int) setting('deposit_percent', '50'),
                'accepting' => setting('accepting_orders', '1') === '1',
                'deliveryNote' => Setting::t('delivery_note'),
                'wa' => substr(wa_link(), strlen('https://wa.me/')),
                'bank' => ['name' => setting('bank_name'), 'holder' => setting('bank_holder'), 'iban' => setting('bank_iban')],
            ],
            'products' => Product::active()->get()->map->toMenuItem()->values(),
            'extras' => Extra::where('is_active', true)->get()->map->toMenuItem()->values(),
            'events' => Event::orderBy('number')->get()->map->toTableCell()->values(),
            'tr' => $locale === 'ar' ? (object) [] : $this->translations($locale),
        ];

        return view('home', [
            'frontend' => $frontend,
            'reviews' => Review::visible()->get(),
            'packages' => $packages,
            'termsCount' => $terms->count(),
            'pages' => Page::all()->keyBy('slug'),
        ]);
    }

    private function translations(string $locale): array
    {
        $path = lang_path($locale.'.json');

        return File::exists($path) ? json_decode(File::get($path), true) : [];
    }
}
