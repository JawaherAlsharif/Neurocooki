<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Support\OrderSort;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $sort = OrderSort::key($request->query('sort'));
        $status = in_array($request->query('status'), Order::STATUSES, true) ? $request->query('status') : null;
        $search = trim((string) $request->query('q'));

        $orders = $request->user()->orders()->withCount('items')
            ->when($status, fn ($q) => $q->where('status', $status))
            ->when($search, fn ($q) => $q->where('code', 'like', '%'.strtoupper($search).'%'))
            ->tap(fn ($q) => OrderSort::apply($q, $sort))
            ->paginate(10)
            ->withQueryString();

        $hasOrders = $orders->total() > 0 || $request->user()->orders()->exists();

        return view('account.orders', compact('orders', 'sort', 'status', 'search', 'hasOrders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->own($request, $order);
        $order->load('items');

        return view('account.order', compact('order'));
    }

    public function reorder(Request $request, Order $order): JsonResponse
    {
        $this->own($request, $order);

        return response()->json(['items' => $order->reorderItems()]);
    }

    // 404 instead of 403 so order codes can't be probed
    private function own(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 404);
    }
}
