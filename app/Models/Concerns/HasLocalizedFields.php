<?php

namespace App\Models\Concerns;

trait HasLocalizedFields
{
    // name_ar / name_en -> picks the one for the current locale
    public function t(string $field): ?string
    {
        $locale = app()->getLocale() === 'en' ? 'en' : 'ar';

        return $this->{$field.'_'.$locale} ?: $this->{$field.'_ar'};
    }
}
