<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Models\Address;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AddressController extends Controller
{
    public function index(Request $request): View
    {
        return view('account.addresses', ['addresses' => $request->user()->addresses]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $address = $user->addresses()->create($this->data($request));

        // the first address becomes the default one
        if ($request->boolean('is_default') || $user->addresses()->count() === 1) {
            $this->makeDefault($address);
        }

        return back()->with('status', __('تمت إضافة العنوان'));
    }

    public function update(Request $request, Address $address): RedirectResponse
    {
        $this->own($request, $address);

        $address->update($this->data($request));
        if ($request->boolean('is_default')) {
            $this->makeDefault($address);
        }

        return back()->with('status', __('تم حفظ العنوان'));
    }

    public function destroy(Request $request, Address $address): RedirectResponse
    {
        $this->own($request, $address);
        $address->delete();

        return back()->with('status', __('تم حذف العنوان'));
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'label' => ['required', 'string', 'max:40'],
            'district' => ['required', 'string', 'max:80'],
            'address' => ['required', 'string', 'max:255'],
        ], [
            'label.*' => __('اكتب اسم للعنوان، مثلاً البيت'),
            'district.*' => __('اكتب الحي'),
            'address.*' => __('اكتب العنوان أو رابط الموقع'),
        ]);
    }

    private function makeDefault(Address $address): void
    {
        $address->user->addresses()->whereKeyNot($address->id)->update(['is_default' => false]);
        $address->update(['is_default' => true]);
    }

    // a customer can only touch their own addresses
    private function own(Request $request, Address $address): void
    {
        abort_unless($address->user_id === $request->user()->id, 404);
    }
}
