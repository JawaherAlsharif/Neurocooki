<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SponsorshipRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SponsorshipController extends Controller
{
    public function index(): View
    {
        return view('admin.sponsorships.index', ['requests' => SponsorshipRequest::latest()->paginate(20)]);
    }

    public function update(Request $request, SponsorshipRequest $sponsorship): RedirectResponse
    {
        $sponsorship->update($request->validate(['status' => ['required', Rule::in(SponsorshipRequest::STATUSES)]]));

        return back()->with('status', __('تم تحديث الحالة'));
    }
}
