<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\StoreStats;
use App\Support\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $period = Period::fromRequest($request);
        $stats = new StoreStats($period);

        $days = Order::where('status', '!=', 'cancelled')
            ->whereBetween('created_at', [$period->start, $period->end])
            ->get(['created_at', 'total'])
            ->groupBy(fn ($o) => $o->created_at->toDateString())
            ->map(fn ($orders, $day) => ['day' => $day, 'orders' => $orders->count(), 'revenue' => $orders->sum('total')])
            ->sortKeysDesc()->values();

        return view('admin.reports', [
            'period' => $period,
            'kpis' => $stats->kpis(),
            'days' => $days,
            'products' => $stats->topProducts(50),
            'districts' => $stats->topDistricts(50),
            'statuses' => $stats->statuses(),
        ]);
    }

    // csv that opens fine in Excel (with BOM for arabic)
    public function export(Request $request, string $type): StreamedResponse
    {
        abort_unless(in_array($type, ['orders', 'products'], true), 404);

        $period = Period::fromRequest($request);
        $name = "neurocookie-{$type}-{$period->start->toDateString()}-{$period->end->toDateString()}.csv";

        return response()->streamDownload(function () use ($type, $period) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            if ($type === 'orders') {
                fputcsv($out, [__('رقم الطلب'), __('تاريخ الطلب'), __('تاريخ التوصيل'), __('العميل'), __('الجوال'), __('الحي'), __('الأصناف'), __('المجموع'), __('الحالة')]);
                Order::with('items')->whereBetween('created_at', [$period->start, $period->end])->orderBy('created_at')
                    ->chunk(200, function ($orders) use ($out) {
                        foreach ($orders as $o) {
                            fputcsv($out, [
                                $o->code, $o->created_at->format('Y-m-d H:i'), $o->delivery_date->toDateString(),
                                $o->name, $o->phone, $o->district,
                                $o->items->map(fn ($i) => $i->quantity.'× '.$i->name.($i->size ? ' ('.$i->size.')' : ''))->implode(__('، ')),
                                $o->total, Order::statusLabel($o->status),
                            ]);
                        }
                    });
            } else {
                fputcsv($out, [__('المنتج'), __('الكمية'), __('المبيعات (ر.س)')]);
                foreach ((new StoreStats($period))->topProducts(500) as $row) {
                    fputcsv($out, [$row->name, $row->qty, $row->revenue]);
                }
            }

            fclose($out);
        }, $name, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
