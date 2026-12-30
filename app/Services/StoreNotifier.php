<?php

namespace App\Services;

use App\Mail\NoticeMail;
use App\Models\Order;
use App\Models\SponsorshipRequest;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

/**
 * Emails sent when something happens in the store.
 * The team hears about new orders and requests, customers about their orders.
 */
class StoreNotifier
{
    public function orderPlaced(Order $order): void
    {
        $order->loadMissing('items', 'user');

        // the customer, in the language they ordered in
        if ($order->user) {
            $this->toCustomer($order, __('استلمنا طلبك :code', ['code' => $order->code], $order->locale), [
                __('شكراً لطلبك من نيروكوكي! وصلنا طلبك وإيصال التحويل.', [], $order->locale),
                __('المجموع: :total ر.س (بدون التوصيل)', ['total' => $order->total], $order->locale),
                __('تاريخ التوصيل: :date', ['date' => $order->delivery_date->format('Y/m/d')], $order->locale),
                __('بنراجع التحويل ونأكد طلبك قريب.', [], $order->locale),
            ]);
        }

        // the team
        $label = fn ($i) => $i->name.($i->size ? ' ('.$i->size.')' : '').($i->note ? ' «'.$i->note.'»' : '');
        $items = $order->itemGroups()->map(function ($group) use ($label) {
            $main = $group->first();
            $extras = $group->slice(1)->map($label)->implode(' + ');

            return $main->quantity.'× '.$label($main).($extras ? ' (+ '.$extras.')' : '');
        })->implode('، ');
        $this->toTeam('orders', new NoticeMail(
            "طلب جديد {$order->code} · {$order->total} ر.س",
            [
                "العميل: {$order->name} · {$order->phone}",
                "التوصيل: {$order->delivery_date->format('Y/m/d')} · {$order->district}",
                "الأصناف: {$items}",
                'راجعي إيصال التحويل وأكدي الطلب.',
            ],
            'فتح الطلب',
            route('admin.orders.show', $order),
        ));
    }

    public function orderStatusChanged(Order $order): void
    {
        if (! $order->user) {
            return;
        }

        $l = $order->locale;
        $message = match ($order->status) {
            'confirmed' => __('تأكدنا من التحويل، وطلبك معتمد ومحجوز ليومك.', [], $l),
            'baking' => __('طلبك الحين في الفرن 🍪', [], $l),
            'out_for_delivery' => __('طلبك مع المندوب وفي الطريق لك.', [], $l),
            'delivered' => __('وصل طلبك، بالعافية! نسعد برأيك.', [], $l),
            'cancelled' => __('تم إلغاء طلبك. إذا عندك سؤال كلمنا على واتساب.', [], $l),
            default => null,
        };

        if ($message) {
            $this->toCustomer($order, __('تحديث على طلبك :code', ['code' => $order->code], $l), [$message]);
        }
    }

    // the receipt has a problem: the reason and a WhatsApp link to sort it out
    public function orderOnHold(Order $order): void
    {
        if (! $order->user) {
            return;
        }

        $l = $order->locale;
        Mail::to($order->user)->locale($l)->send(new NoticeMail(
            __('طلبك :code يحتاج متابعة', ['code' => $order->code], $l),
            array_filter([
                __('راجعنا إيصال التحويل ولقينا مشكلة، فوقفنا طلبك مؤقتاً.', [], $l),
                __('السبب: :reason', ['reason' => $order->holdText($l)], $l),
                __('طلبك محفوظ ومحجوز، ما يحتاج تطلب من جديد. تواصل معنا على الواتساب ونكمله لك.', [], $l),
            ]),
            __('تواصل معنا على الواتساب', [], $l),
            wa_link(__('مرحباً، بخصوص طلبي :code', ['code' => $order->code], $l)),
        ));
    }

    public function sponsorshipRequested(SponsorshipRequest $request): void
    {
        $this->toTeam('sponsorships', new NoticeMail(
            "طلب رعاية جديد · {$request->organization}",
            [
                "المسؤول: {$request->contact_name} · {$request->phone}",
                "التاريخ: {$request->event_date->format('Y/m/d')} · {$request->days} يوم × {$request->per_day} حبة",
                "الباقة: {$request->package}",
                $request->notes ? "ملاحظات: {$request->notes}" : '',
            ],
            'فتح طلبات الرعاية',
            route('admin.sponsorships.index'),
        ));
    }

    private function toCustomer(Order $order, string $title, array $lines): void
    {
        Mail::to($order->user)->locale($order->locale)->send(new NoticeMail(
            $title,
            array_filter($lines),
            __('تتبع طلبك', [], $order->locale),
            route('account.orders.show', $order),
        ));
    }

    // everyone in the team who handles that section
    private function toTeam(string $section, NoticeMail $mail): void
    {
        $mail->lines = array_values(array_filter($mail->lines));

        User::where('is_admin', true)->get()
            ->filter(fn (User $user) => $user->canManage($section))
            ->each(fn (User $user) => Mail::to($user)->locale('ar')->send(clone $mail));
    }
}
