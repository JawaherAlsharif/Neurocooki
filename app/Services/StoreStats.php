<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\SponsorshipRequest;
use App\Models\User;
use App\Support\Period;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class StoreStats
{
    public function __construct(private Period $period) {}

    // orders that count as sales (cancelled ones don't)
    private function sales(Period $p)
    {
        return Order::where('status', '!=', 'cancelled')->whereBetween('created_at', [$p->start, $p->end]);
    }

    public function kpis(): array
    {
        $now = $this->numbers($this->period);
        $before = $this->numbers($this->period->previous());

        return collect($now)->map(fn ($value, $key) => [
            'value' => $value,
            'change' => $before[$key] > 0 ? round(($value - $before[$key]) / $before[$key] * 100) : null,
        ])->all();
    }

    private function numbers(Period $p): array
    {
        $revenue = (int) $this->sales($p)->sum('total');
        $orders = $this->sales($p)->count();

        return [
            'revenue' => $revenue,
            'orders' => $orders,
            'average' => $orders ? (int) round($revenue / $orders) : 0,
            'items' => (int) OrderItem::whereHas('order', fn ($q) => $q->where('status', '!=', 'cancelled')->whereBetween('created_at', [$p->start, $p->end]))->sum('quantity'),
            'customers' => User::where('is_admin', false)->whereBetween('created_at', [$p->start, $p->end])->count(),
            'sponsorships' => SponsorshipRequest::whereBetween('created_at', [$p->start, $p->end])->count(),
        ];
    }

    // revenue and order count per hour / day / month
    public function series(): array
    {
        $bucket = $this->period->bucket();
        $format = ['hour' => 'H', 'day' => 'Y-m-d', 'month' => 'Y-m'][$bucket];

        $grouped = $this->sales($this->period)->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->format($format));

        $labels = [];
        $revenue = [];
        $orders = [];
        $cursor = $this->period->start;
        $step = ['hour' => 'addHour', 'day' => 'addDay', 'month' => 'addMonth'][$bucket];

        while ($cursor->lte($this->period->end)) {
            $key = $cursor->format($format);
            $labels[] = match ($bucket) {
                'hour' => $cursor->format('H:00'),
                'day' => $cursor->format('m/d'),
                'month' => $cursor->locale(app()->getLocale())->translatedFormat('M'),
            };
            $revenue[] = (int) ($grouped[$key] ?? collect())->sum('total');
            $orders[] = ($grouped[$key] ?? collect())->count();
            $cursor = $cursor->$step();
        }

        return compact('labels', 'revenue', 'orders');
    }

    public function statuses(): array
    {
        return Order::whereBetween('created_at', [$this->period->start, $this->period->end])
            ->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status')->all();
    }

    public function topProducts(int $limit = 6): Collection
    {
        return OrderItem::query()
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.status', '!=', 'cancelled')
            ->whereBetween('orders.created_at', [$this->period->start, $this->period->end])
            ->selectRaw('order_items.name, sum(order_items.quantity) as qty, sum(order_items.quantity * order_items.unit_price) as revenue')
            ->groupBy('order_items.name')
            ->orderByDesc('qty')
            ->limit($limit)
            ->get();
    }

    public function topDistricts(int $limit = 6): Collection
    {
        return $this->sales($this->period)
            ->selectRaw('district, count(*) as orders, sum(total) as revenue')
            ->groupBy('district')->orderByDesc('orders')->limit($limit)->get();
    }

    // what needs baking in the coming week
    public static function upcomingDeliveries(int $days = 7): Collection
    {
        $from = CarbonImmutable::today();

        return Order::whereIn('status', ['pending', 'on_hold', 'confirmed', 'baking'])
            ->whereBetween('delivery_date', [$from, $from->addDays($days - 1)])
            ->withSum('items', 'quantity')
            ->orderBy('delivery_date')
            ->get()
            ->groupBy(fn ($o) => $o->delivery_date->toDateString());
    }
}
