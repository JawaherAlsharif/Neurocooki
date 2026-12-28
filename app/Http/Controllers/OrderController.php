<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreOrderRequest;
use App\Services\OrderPricing;
use App\Services\StoreNotifier;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(StoreOrderRequest $request, OrderPricing $pricing, StoreNotifier $notify): JsonResponse
    {
        abort_if(setting('accepting_orders', '1') !== '1', 422, __('استقبال الطلبات متوقف مؤقتاً، تابعونا لمعرفة موعد الفتح'));

        $lines = $pricing->lines($request->cart());

        // receipts are private, only the admin can open them
        $receipt = $request->file('receipt')->store('receipts', 'local');

        $order = DB::transaction(function () use ($request, $lines, $pricing, $receipt) {
            $order = $request->user()->orders()->create([
                ...$request->safe()->only(['name', 'phone', 'district', 'address', 'notes', 'delivery_date']),
                'payment_method' => 'transfer',
                'receipt_path' => $receipt,
                'total' => $pricing->total($lines),
                'locale' => app()->getLocale(),
            ]);

            $order->items()->createMany($lines);

            if ($request->boolean('save_address')) {
                $request->user()->addresses()->firstOrCreate(
                    ['district' => $order->district, 'address' => $order->address],
                    ['label' => __('عنوان :n', ['n' => $request->user()->addresses()->count() + 1]),
                        'is_default' => ! $request->user()->addresses()->exists()],
                );
            }

            return $order;
        });

        $notify->orderPlaced($order);

        return response()->json([
            'code' => $order->code,
            'total' => $order->total,
            'url' => route('account.orders.show', $order),
        ], 201);
    }
}
