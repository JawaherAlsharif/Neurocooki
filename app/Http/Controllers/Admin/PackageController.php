<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(): View
    {
        return view('admin.packages.index', ['packages' => Package::orderBy('min_qty')->get()]);
    }

    public function create(): View
    {
        return view('admin.packages.form', ['package' => new Package(['is_active' => true, 'color' => '#E7A35A', 'eyebrow' => 'PACKAGE'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Package::create($this->data($request));

        return redirect()->route('admin.packages.index')->with('status', __('تمت إضافة الباقة'));
    }

    public function edit(Package $package): View
    {
        return view('admin.packages.form', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $package->update($this->data($request, $package));

        return redirect()->route('admin.packages.index')->with('status', __('تم حفظ الباقة'));
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return back()->with('status', __('تم حذف الباقة'));
    }

    private function data(Request $request, ?Package $package = null): array
    {
        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:60'],
            'name_en' => ['required', 'string', 'max:60'],
            'eyebrow' => ['required', 'string', 'max:30'],
            'min_qty' => ['required', 'integer', 'min:1'],
            'max_qty' => ['required', 'integer', 'gte:min_qty'],
            'price_classic' => ['required', 'numeric', 'min:0'],
            'price_filled' => ['required', 'numeric', 'min:0'],
            'flavors_ar' => ['nullable', 'string', 'max:255'], 'flavors_en' => ['nullable', 'string', 'max:255'],
            'serving_ar' => ['nullable', 'string', 'max:255'], 'serving_en' => ['nullable', 'string', 'max:255'],
            'bonus_ar' => ['nullable', 'string', 'max:255'], 'bonus_en' => ['nullable', 'string', 'max:255'],
            'highlights_ar' => ['nullable', 'string'], 'highlights_en' => ['nullable', 'string'],
            'requirements_ar' => ['nullable', 'string'], 'requirements_en' => ['nullable', 'string'],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort' => ['nullable', 'integer', 'min:0'],
        ], ['max_qty.gte' => __('الحد الأعلى لازم يكون أكبر من أو يساوي الحد الأدنى')]);

        // two active packages can't cover the same quantities
        $overlap = Package::where('is_active', true)
            ->when($package, fn ($q) => $q->whereKeyNot($package->id))
            ->where('min_qty', '<=', $data['max_qty'])->where('max_qty', '>=', $data['min_qty'])
            ->first();
        if ($overlap && $request->boolean('is_active')) {
            back()->withInput()->withErrors(['min_qty' => __('المدى يتداخل مع :name (:min–:max)', ['name' => $overlap->t('name'), 'min' => $overlap->min_qty, 'max' => $overlap->max_qty])])->throwResponse();
        }

        $data['sort'] ??= 0;
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        return $data;
    }
}
