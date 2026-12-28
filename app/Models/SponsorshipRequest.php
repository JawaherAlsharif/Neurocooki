<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SponsorshipRequest extends Model
{
    public const STATUSES = ['new', 'contacted', 'confirmed', 'declined'];

    protected $fillable = [
        'organization', 'contact_name', 'phone', 'event_date', 'days', 'per_day', 'package', 'notes', 'status',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'date'];
    }

    // saved as text so it still reads right if packages change later
    public static function packageLabel(int $total): string
    {
        [$type, $package] = Package::classify($total);

        return match ($type) {
            'package' => $package->name_ar,
            'between' => 'بين الباقتين',
            'custom' => 'عرض سعر خاص',
            default => 'طلب عادي (أقل من الحد الأدنى)',
        };
    }

    public function total(): int
    {
        return $this->days * $this->per_day;
    }

    // same rule as the packages file
}
