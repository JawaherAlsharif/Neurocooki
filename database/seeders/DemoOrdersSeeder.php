<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

// sample customers and orders so the dashboard and the customer pages have something to show
class DemoOrdersSeeder extends Seeder
{
    private Collection $products;

    private array $districts = ['الروضة', 'الزهراء', 'الشاطئ', 'السلامة', 'النعيم', 'المحمدية', 'الخالدية', 'أبحر'];

    public function run(): void
    {
        if (Order::count() > 0) {
            return;
        }

        $this->products = Product::where('is_active', true)->get();

        $this->demoCustomerOrders();
        $this->storeHistory();
        $this->sponsorships();
    }

    // the ready customer account gets one order in each stage
    private function demoCustomerOrders(): void
    {
        $customer = User::firstWhere('email', config('demo.customer.email'));
        if (! $customer) {
            return;
        }

        $plan = [
            ['delivered', 40, -36, [['cl', 'r', 6], ['br', 'r', 4]]],
            ['delivered', 18, -14, [['nt', null, 1], ['ch', 's', 6]]],
            ['cancelled', 9, -6, [['rv', 'r', 3]]],
            ['out_for_delivery', 2, 0, [['ps', 'r', 4], ['mt', 'r', 4]]],
            ['baking', 1, 1, [['kd', 'r', 6]]],
            ['pending', 0, 3, [['cl', 's', 10], ['mb', 'r', 2]]],
        ];

        foreach ($plan as [$status, $daysAgo, $deliveryIn, $items]) {
            $lines = collect($items)->map(function ($i) {
                $product = $this->products->firstWhere('slug', $i[0]);

                return $product ? [$product, $i[1], $i[2]] : null;
            })->filter();

            // never in the future, even for today's order
            $created = now()->subDays($daysAgo)->setTime(rand(10, 22), rand(0, 59));
            if ($created->isFuture()) {
                $created = now()->subMinutes(rand(20, 180));
            }

            $this->makeOrder($customer, $created, now()->addDays($deliveryIn)->startOfDay(), $status, $lines, 'الروضة', 'شارع الأمير سلطان');
        }
    }

    private function storeHistory(): void
    {
        $names = ['نورة', 'ريم', 'سارة', 'لمى', 'جود', 'عبدالله', 'فهد', 'هيا', 'دانة', 'مشاعل', 'رهف', 'يوسف'];

        $customers = collect($names)->map(fn ($name, $i) => User::forceCreate([
            'name' => $name,
            'email' => "demo{$i}@neurocooki.test",
            'phone' => '05'.str_pad((string) (10000000 + $i * 7919), 8, '0', STR_PAD_LEFT),
            'password' => 'password',
            'email_verified_at' => now(),
            'is_demo' => true,
            'created_at' => now()->subDays(rand(0, 120)),
        ]));

        for ($i = 0; $i < 140; $i++) {
            // more orders on recent days
            $created = Carbon::now()->subDays((int) floor(pow(mt_rand() / mt_getrandmax(), 1.6) * 150))->setTime(rand(9, 23), rand(0, 59));
            if ($created->isFuture()) {
                $created = now()->subMinutes(rand(5, 300));
            }

            $delivery = $created->copy()->addDays(rand(2, 6))->startOfDay();
            $status = match (true) {
                $delivery->isPast() => rand(1, 12) === 1 ? 'cancelled' : 'delivered',
                $delivery->diffInDays(now(), true) <= 1 => 'baking',
                default => ['pending', 'confirmed', 'confirmed'][rand(0, 2)],
            };

            $lines = $this->products->random(rand(1, 3))->map(function ($product) {
                $size = $product->hasSizes() ? collect($product->sizes)->pluck('code')->random() : null;

                return [$product, $size, $product->hasSizes() ? rand(2, 12) : 1];
            });

            $this->makeOrder($customers->random(), $created, $delivery, $status, $lines, $this->districts[array_rand($this->districts)], 'عنوان تجريبي');
        }
    }

    private function sponsorships(): void
    {
        foreach ([['نادي الإبداع', 2, 150, 'new'], ['معرض صنع بيدي', 3, 120, 'contacted'], ['فريق تطوعي', 1, 300, 'confirmed']] as [$org, $days, $per, $st]) {
            SponsorshipRequest::forceCreate([
                'organization' => $org, 'contact_name' => 'منسقة الفعالية', 'phone' => '0555555555',
                'event_date' => now()->addDays(rand(5, 30)), 'days' => $days, 'per_day' => $per,
                'package' => SponsorshipRequest::packageLabel($days * $per), 'status' => $st, 'is_demo' => true,
            ]);
        }
    }

    private function makeOrder(User $customer, Carbon $created, Carbon $delivery, string $status, Collection $lines, string $district, string $address): void
    {
        $order = $customer->orders()->create([
            'name' => $customer->name, 'phone' => $customer->phone,
            'district' => $district, 'address' => $address,
            'delivery_date' => $delivery, 'receipt_path' => 'receipts/pending.svg',
            'total' => 0, 'status' => $status, 'locale' => 'ar',
        ]);

        $total = 0;
        foreach ($lines as [$product, $size, $qty]) {
            $price = $product->priceFor($size);
            $order->items()->create([
                'product_id' => $product->id, 'name' => $product->name_ar,
                'size' => $size ? $product->sizeName($size, 'ar') : null, 'size_code' => $size,
                'quantity' => $qty, 'unit_price' => $price,
            ]);
            $total += $qty * $price;
        }

        $path = "receipts/demo-{$order->code}.svg";
        Storage::disk('local')->put($path, $this->receipt($order->code, $customer->name, $total, $created));

        $order->forceFill(['total' => $total, 'receipt_path' => $path, 'created_at' => $created, 'updated_at' => $created])->save();
    }

    // a plain transfer confirmation, clearly marked as a sample
    private function receipt(string $code, string $from, int $amount, Carbon $when): string
    {
        $ref = strtoupper(substr(md5($code), 0, 12));
        $date = $when->format('Y/m/d · H:i');
        $from = e($from);

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="360" height="560" viewBox="0 0 360 560" font-family="Tahoma, Arial, sans-serif">
 <rect width="360" height="560" rx="22" fill="#f4f6f8"/>
 <rect x="16" y="16" width="328" height="528" rx="18" fill="#fff" stroke="#e3e7eb"/>
 <circle cx="180" cy="86" r="34" fill="#e6f4ea"/>
 <path d="M164 87l11 11 21-23" fill="none" stroke="#2e8b57" stroke-width="6" stroke-linecap="round" stroke-linejoin="round"/>
 <text x="180" y="150" text-anchor="middle" font-size="20" font-weight="700" fill="#1f2a33">تم التحويل بنجاح</text>
 <text x="180" y="196" text-anchor="middle" font-size="34" font-weight="700" fill="#1f2a33">{$amount}.00 <tspan font-size="16">ر.س</tspan></text>
 <line x1="40" y1="226" x2="320" y2="226" stroke="#e3e7eb" stroke-dasharray="5 5"/>
 <g font-size="14" fill="#6b7782">
  <text x="320" y="262" text-anchor="end">من</text><text x="40" y="262" fill="#1f2a33" font-weight="700">{$from}</text>
  <text x="320" y="300" text-anchor="end">إلى</text><text x="40" y="300" fill="#1f2a33" font-weight="700">نيروكوكي</text>
  <text x="320" y="338" text-anchor="end">الملاحظة</text><text x="40" y="338" fill="#1f2a33" font-weight="700">{$code}</text>
  <text x="320" y="376" text-anchor="end">التاريخ</text><text x="40" y="376" fill="#1f2a33">{$date}</text>
  <text x="320" y="414" text-anchor="end">الرقم المرجعي</text><text x="40" y="414" fill="#1f2a33">{$ref}</text>
 </g>
 <rect x="40" y="452" width="280" height="56" rx="12" fill="#fff7e6" stroke="#f0c36d" stroke-dasharray="6 4"/>
 <text x="180" y="477" text-anchor="middle" font-size="13" font-weight="700" fill="#8a5a00">إيصال تجريبي للعرض</text>
 <text x="180" y="497" text-anchor="middle" font-size="12" fill="#8a5a00">ليس تحويلاً حقيقياً</text>
</svg>
SVG;
    }
}
