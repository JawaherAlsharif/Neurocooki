<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\StoreNotifier;
use App\Support\OrderSort;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));
        $delivery = $request->query('delivery');
        $sort = OrderSort::key($request->query('sort'));

        $orders = Order::withCount('items')
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where(fn ($q) => $q
                ->where('code', 'like', "%{$search}%")
                ->orWhere('name', 'like', "%{$search}%")
                ->orWhere('phone', 'like', "%{$search}%")))
            ->when($delivery, fn ($q) => $q->whereDate('delivery_date', $delivery))
            ->tap(fn ($q) => OrderSort::apply($q, $sort))
            ->paginate(20)
            ->withQueryString();

        $counts = Order::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.orders.index', compact('orders', 'status', 'search', 'delivery', 'counts', 'sort'));
    }

    public function show(Order $order): View
    {
        $order->load('items');

        return view('admin.orders.show', compact('order'));
    }

    public function update(Request $request, Order $order, StoreNotifier $notify): RedirectResponse
    {
        $data = $request->validate(['status' => ['required', Rule::in(Order::STATUSES)]]);

        $order->update($data);

        // the customer gets an email when the status really changes
        if ($order->wasChanged('status')) {
            $notify->orderStatusChanged($order);
        }

        return back()->with('status', 'تم تحديث حالة الطلب');
    }

    public function print(Order $order): View
    {
        $order->load('items');

        return view('admin.orders.print', compact('order'));
    }

    public function receipt(Order $order): StreamedResponse
    {
        abort_unless($order->receipt_path && Storage::disk('local')->exists($order->receipt_path), 404);

        // receipts are shown as files only, never run as pages
        return Storage::disk('local')->response($order->receipt_path, null, [
            'Content-Security-Policy' => "default-src 'none'; style-src 'unsafe-inline'; img-src data:",
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
