<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\StaffInviteMail;
use App\Models\User;
use App\Support\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        return view('admin.team', ['members' => User::where('is_admin', true)->orderByRaw("role = 'owner' desc")->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email', 'max:120'],
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => [Rule::in(array_keys(User::SECTIONS))],
        ], ['permissions.required' => __('اختاري قسم واحد على الأقل')]);

        $user = User::firstWhere('email', $data['email']);
        if ($user?->is_admin) {
            return back()->withInput()->withErrors(['email' => __('هذا الإيميل موجود في الفريق')]);
        }

        // an existing customer account can be promoted, otherwise create one
        $user ??= new User(['email' => $data['email'], 'password' => Str::random(40)]);
        $user->name = $user->exists ? $user->name : $data['name'];
        $user->forceFill([
            'is_admin' => true,
            'role' => 'staff',
            'permissions' => $data['permissions'],
            'email_verified_at' => $user->email_verified_at ?? now(),
        ])->save();

        $url = route('password.reset', ['token' => Password::createToken($user), 'email' => $user->email]);
        Mail::to($user)->send(new StaffInviteMail($user, $request->user(), $url));

        if (Demo::enabled()) {
            session()->flash('demo_link', $url);
        }

        return back()->with('status', __('أرسلنا دعوة لـ :email', ['email' => $user->email]));
    }

    public function update(Request $request, User $member): RedirectResponse
    {
        abort_if($member->isOwner(), 403);

        $data = $request->validate([
            'permissions' => ['required', 'array', 'min:1'],
            'permissions.*' => [Rule::in(array_keys(User::SECTIONS))],
        ], ['permissions.required' => __('اختاري قسم واحد على الأقل')]);

        $member->forceFill(['permissions' => $data['permissions']])->save();

        return back()->with('status', __('تم تحديث صلاحيات :name', ['name' => $member->name]));
    }

    public function destroy(User $member): RedirectResponse
    {
        abort_if($member->isOwner(), 403);

        // keep the account (and their orders), just remove panel access
        $member->forceFill(['is_admin' => false, 'role' => null, 'permissions' => null])->save();

        return back()->with('status', __('تم إلغاء وصول :name للوحة التحكم', ['name' => $member->name]));
    }
}
