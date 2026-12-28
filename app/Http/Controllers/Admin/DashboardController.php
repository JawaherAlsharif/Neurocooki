<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\SponsorshipRequest;
use App\Services\StoreStats;
use App\Support\Period;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $period = Period::fromRequest($request);
        $stats = new StoreStats($period);

        return view('admin.dashboard', [
            'period' => $period,
            'kpis' => $stats->kpis(),
            'series' => $stats->series(),
            'statuses' => $stats->statuses(),
            'topProducts' => $stats->topProducts(),
            'topDistricts' => $stats->topDistricts(),
            'upcoming' => StoreStats::upcomingDeliveries(),
            'pending' => Order::where('status', 'pending')->count(),
            'newSponsorships' => SponsorshipRequest::where('status', 'new')->count(),
            'recent' => Order::latest()->limit(6)->get(),
        ]);
    }
}
