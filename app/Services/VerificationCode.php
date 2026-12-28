<?php

namespace App\Services;

use App\Mail\VerificationCodeMail;
use App\Models\User;
use App\Support\Demo;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

/**
 * 6-digit codes sent by email, used when signing up (purpose "verify")
 * and on every sign in (purpose "login").
 */
class VerificationCode
{
    public const MINUTES = 15;

    public const MAX_TRIES = 5;

    public function send(User $user, string $purpose = 'verify'): void
    {
        $code = (string) random_int(100000, 999999);

        // only the hash is kept, the code itself lives in the email
        Cache::put($this->key($user, $purpose), ['hash' => Hash::make($code), 'tries' => 0], now()->addMinutes(self::MINUTES));

        Mail::to($user)->send(new VerificationCodeMail($user, $code, $purpose));

        // emails aren't sent in the demo, so the code is shown on the page
        if (Demo::enabled()) {
            session()->put('demo_code', $code);
        }
    }

    public function check(User $user, string $code, string $purpose = 'verify'): bool
    {
        $key = $this->key($user, $purpose);
        $entry = Cache::get($key);

        if (! $entry) {
            return false;
        }

        if (! Hash::check($code, $entry['hash'])) {
            // too many wrong guesses burns the code, a new one has to be sent
            $entry['tries']++;
            $entry['tries'] >= self::MAX_TRIES
                ? Cache::forget($key)
                : Cache::put($key, $entry, now()->addMinutes(self::MINUTES));

            return false;
        }

        Cache::forget($key);
        session()->forget('demo_code');

        return true;
    }

    private function key(User $user, string $purpose): string
    {
        return "code:{$purpose}:{$user->id}";
    }
}
