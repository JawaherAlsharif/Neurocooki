<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;

class OrderSort
{
    public const OPTIONS = [
        'newest' => 'الأحدث أولاً',
        'oldest' => 'الأقدم أولاً',
        'delivery_soon' => 'التوصيل الأقرب',
        'delivery_late' => 'التوصيل الأبعد',
        'total_high' => 'المبلغ الأعلى',
        'total_low' => 'المبلغ الأقل',
    ];

    // translated labels for the customer pages
    public static function labels(): array
    {
        return [
            'newest' => __('الأحدث أولاً'),
            'oldest' => __('الأقدم أولاً'),
            'delivery_soon' => __('التوصيل الأقرب'),
            'delivery_late' => __('التوصيل الأبعد'),
            'total_high' => __('المبلغ الأعلى'),
            'total_low' => __('المبلغ الأقل'),
        ];
    }

    public static function key(?string $sort): string
    {
        return array_key_exists((string) $sort, self::OPTIONS) ? $sort : 'newest';
    }

    public static function apply(Builder $query, ?string $sort): Builder
    {
        return match (self::key($sort)) {
            'oldest' => $query->oldest()->oldest('id'),
            'delivery_soon' => $query->orderBy('delivery_date')->latest(),
            'delivery_late' => $query->orderByDesc('delivery_date')->latest(),
            'total_high' => $query->orderByDesc('total')->latest(),
            'total_low' => $query->orderBy('total')->latest(),
            default => $query->latest()->latest('id'),
        };
    }
}
