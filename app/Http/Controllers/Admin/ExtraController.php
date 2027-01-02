<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extra;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ExtraController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        Extra::create($this->data($request));

        return back()->with('status', __('تمت إضافة الإضافة'));
    }

    public function update(Request $request, Extra $extra): RedirectResponse
    {
        $extra->update($this->data($request));

        return back()->with('status', __('تم حفظ الإضافة'));
    }

    public function destroy(Extra $extra): RedirectResponse
    {
        $extra->delete();

        return back()->with('status', __('تم حذف الإضافة'));
    }

    private function data(Request $request): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:60'],
            'name_en' => ['required', 'string', 'max:60'],
            'price' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_active'] = $request->boolean('is_active');
        $data['asks_text'] = $request->boolean('asks_text');

        return $data;
    }
}
