<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\VerificationCode;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Sign in is two steps: email + password, then a code sent by email.
 */
class LoginController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request, VerificationCode $codes): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // 5 tries per email + ip, then wait
        $key = Str::lower($credentials['email']).'|'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'email' => __('محاولات كثيرة، جرّب بعد :sec ثانية', ['sec' => RateLimiter::availableIn($key)]),
            ]);
        }

        // check the password without signing in yet
        if (! Auth::validate($credentials)) {
            RateLimiter::hit($key, 60);

            throw ValidationException::withMessages(['email' => __('الإيميل أو كلمة المرور غلط')]);
        }

        RateLimiter::clear($key);

        $user = User::firstWhere('email', $credentials['email']);
        $request->session()->put('login.pending', ['id' => $user->id, 'remember' => $request->boolean('remember')]);
        $codes->send($user, 'login');

        return redirect()->route('login.code');
    }

    public function code(Request $request): View|RedirectResponse
    {
        $user = $this->pending($request);
        if (! $user) {
            return redirect()->route('login');
        }

        return view('auth.login-code', ['email' => $user->email]);
    }

    public function confirm(Request $request, VerificationCode $codes): RedirectResponse
    {
        $user = $this->pending($request);
        if (! $user) {
            return redirect()->route('login')->withErrors(['email' => __('انتهت الجلسة، سجّل دخولك مرة ثانية')]);
        }

        $request->validate(['code' => ['required', 'digits:6']], ['code.*' => __('الرمز ٦ أرقام')]);

        if (! $codes->check($user, $request->input('code'), 'login')) {
            throw ValidationException::withMessages(['code' => __('الرمز غلط أو انتهت صلاحيته')]);
        }

        // the code reached their inbox, so the email is confirmed too
        if (! $user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        Auth::login($user, $request->session()->pull('login.pending')['remember'] ?? false);
        $request->session()->regenerate();

        $home = $user->is_admin ? $user->adminHome() : route('account.orders');

        return redirect()->intended($home);
    }

    public function resend(Request $request, VerificationCode $codes): RedirectResponse
    {
        $user = $this->pending($request);
        if (! $user) {
            return redirect()->route('login');
        }

        $codes->send($user, 'login');

        return back()->with('status', __('أرسلنا لك رمز جديد'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }

    private function pending(Request $request): ?User
    {
        $id = $request->session()->get('login.pending.id');

        return $id ? User::find($id) : null;
    }
}
