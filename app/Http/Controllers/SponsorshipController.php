<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSponsorshipRequest;
use App\Models\SponsorshipRequest;
use App\Services\StoreNotifier;
use Illuminate\Http\JsonResponse;

class SponsorshipController extends Controller
{
    public function store(StoreSponsorshipRequest $request, StoreNotifier $notify): JsonResponse
    {
        $data = $request->validated();
        $data['package'] = SponsorshipRequest::packageLabel($data['days'] * $data['per_day']);

        $notify->sponsorshipRequested(SponsorshipRequest::create($data));

        return response()->json(['message' => __('وصلنا طلبكم! بنتواصل معكم قريب.')], 201);
    }
}
