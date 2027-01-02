<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings', ['s' => Setting::cached()]);
    }

    public function update(Request $request): RedirectResponse
    {
        // people paste ibans with spaces or in lower case
        if ($request->filled('bank_iban')) {
            $request->merge(['bank_iban' => strtoupper(preg_replace('/\s+/', '', $request->input('bank_iban')))]);
        }

        $data = $request->validate([
            'accepting_orders' => ['nullable', 'boolean'],
            'notice_days' => ['required', 'integer', 'between:0,30'],
            'deposit_percent' => ['required', 'integer', 'between:0,100'],
            'announcement_ar' => ['nullable', 'string', 'max:160'], 'announcement_en' => ['nullable', 'string', 'max:160'],
            'delivery_note_ar' => ['nullable', 'string', 'max:300'], 'delivery_note_en' => ['nullable', 'string', 'max:300'],
            'about_p1_ar' => ['required', 'string', 'max:1500'], 'about_p1_en' => ['nullable', 'string', 'max:1500'],
            'about_p2_ar' => ['nullable', 'string', 'max:1500'], 'about_p2_en' => ['nullable', 'string', 'max:1500'],
            'about_quote_ar' => ['nullable', 'string', 'max:300'], 'about_quote_en' => ['nullable', 'string', 'max:300'],
            'whatsapp' => ['required', 'regex:/^05\d{8}$/'],
            'instagram' => ['nullable', 'regex:/^[A-Za-z0-9._]{1,30}$/'],
            'tiktok' => ['nullable', 'regex:/^[A-Za-z0-9._]{1,30}$/'],
            'x' => ['nullable', 'regex:/^[A-Za-z0-9_]{1,30}$/'],
            'email' => ['nullable', 'email'],
            'linktree' => ['nullable', 'regex:/^[A-Za-z0-9._-]{1,40}$/'],
            'bank_name' => ['nullable', 'string', 'max:60'],
            'bank_holder' => ['nullable', 'string', 'max:80'],
            'bank_iban' => ['nullable', 'regex:/^SA\d{22}$/'],
        ], [
            'whatsapp.regex' => __('رقم الواتساب لازم يبدأ بـ 05 ويكون ١٠ أرقام'),
            'bank_iban.regex' => __('الآيبان السعودي يبدأ بـ SA وبعده ٢٢ رقم بدون مسافات'),
            '*.regex' => __('اكتبي اسم الحساب فقط بدون @ أو رابط'),
        ]);

        $data['accepting_orders'] = $request->boolean('accepting_orders') ? '1' : '0';

        Setting::put(array_map(fn ($v) => $v === null ? '' : (string) $v, $data));

        return back()->with('status', __('تم حفظ إعدادات المتجر'));
    }
}
