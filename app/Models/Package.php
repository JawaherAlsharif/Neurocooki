<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasLocalizedFields;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'price_classic' => 'float',
            'price_filled' => 'float',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): void
    {
        $query->where('is_active', true)->orderBy('min_qty');
    }

    /**
     * Which package a total number of cookies falls into.
     * Returns [type, package] where type is regular, package, between or custom.
     */
    public static function classify(int $total): array
    {
        $packages = static::active()->get();

        if ($packages->isEmpty() || $total < $packages->first()->min_qty) {
            return ['regular', null];
        }

        if ($match = $packages->first(fn ($p) => $total >= $p->min_qty && $total <= $p->max_qty)) {
            return ['package', $match];
        }

        return $total > $packages->max('max_qty') ? ['custom', null] : ['between', null];
    }

    public function toFront(): array
    {
        return [
            'id' => $this->id,
            'eyebrow' => $this->eyebrow,
            'name' => $this->t('name'),
            'min' => $this->min_qty,
            'max' => $this->max_qty,
            'classic' => $this->price_classic,
            'filled' => $this->price_filled,
            'flavors' => $this->t('flavors'),
            'serving' => $this->t('serving'),
            'bonus' => $this->t('bonus'),
            'requirements' => lines($this->t('requirements')),
        ];
    }
}
