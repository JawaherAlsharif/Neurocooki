<?php

use App\Models\Setting;

// a textarea value split into clean lines
if (! function_exists('lines')) {
    function lines(?string $text): array
    {
        return collect(preg_split('/\R/u', (string) $text))->map(fn ($l) => trim($l))->filter()->values()->all();
    }
}

if (! function_exists('setting')) {
    function setting(string $key, ?string $default = null): ?string
    {
        return Setting::get($key, $default);
    }
}

// arabic digits only on the arabic site
if (! function_exists('ar_num')) {
    function ar_num(int|float|string $n): string
    {
        $n = is_float($n) && floor($n) == $n ? (int) $n : $n;

        return app()->getLocale() === 'ar' ? strtr((string) $n, array_combine(str_split('0123456789'), mb_str_split('٠١٢٣٤٥٦٧٨٩'))) : (string) $n;
    }
}

if (! function_exists('wa_link')) {
    function wa_link(?string $text = null): string
    {
        $url = 'https://wa.me/966'.substr(setting('whatsapp', '0500286195'), 1);

        return $text ? $url.'?text='.rawurlencode($text) : $url;
    }
}
