<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\VerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class VerifyEmailController extends Controller
{
    public function notice(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasVerifiedEmail()) {
            return redirect()->intended(route('account.orders'));
        }

        return view('auth.verify');
    }

    public function verify(Request $request, VerificationCode $codes): RedirectResponse
    {
        $request->validate(['code' => ['required', 'digits:6']], ['code.*' => __('الرمز ٦ أرقام')]);

        if (! $codes->check($request->user(), $request->input('code'))) {
            throw ValidationException::withMessages(['code' => __('الرمز غلط أو انتهت صلاحيته')]);
        }

        $request->user()->markEmailAsVerified();

        return redirect()->intended(route('account.orders'))->with('status', __('تم تفعيل حسابك، أهلاً فيك!'));
    }

    public function resend(Request $request): RedirectResponse
    {
        if (! $request->user()->hasVerifiedEmail()) {
            $request->user()->sendEmailVerificationNotification();
        }

        return back()->with('status', __('أرسلنا لك رمز جديد'));
    }
}
