<?php

namespace App\Support;

use App\Models\User;

class Demo
{
    public static function enabled(): bool
    {
        return (bool) config('demo.enabled');
    }

    // the shared demo accounts can't have their email or password changed
    public static function isDemoAccount(User|string|null $user): bool
    {
        $email = $user instanceof User ? $user->email : $user;

        return self::enabled() && in_array(strtolower((string) $email), [
            strtolower(config('demo.admin.email')),
            strtolower(config('demo.customer.email')),
        ], true);
    }
}
