<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedFields;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasLocalizedFields;

    public const CATEGORIES = ['classic', 'signature', 'cake'];

    protected $fillable = [
        'slug', 'category', 'name_ar', 'name_en', 'tagline_ar', 'tagline_en',
        'sizes', 'price', 'image', 'sort', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sizes' => 'array'];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true)->orderBy('sort');
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function hasSizes(): bool
    {
        return ! empty($this->sizes);
    }

    // sizes look like [['code' => 's', 'ar' => 'صغير', 'en' => 'Small', 'price' => 5], ...]
    public function size(?string $code): ?array
    {
        return collect($this->sizes ?? [])->firstWhere('code', $code);
    }

    public function priceFor(?string $code): ?int
    {
        if (! $this->hasSizes()) {
            return $this->price;
        }

        $size = $this->size($code);

        return $size ? (int) $size['price'] : null;
    }

    public function sizeName(string $code, ?string $locale = null): ?string
    {
        $size = $this->size($code);
        $locale ??= app()->getLocale();

        return $size ? ($size[$locale] ?? null ?: $size['ar']) : null;
    }

    public function lowestPrice(): ?int
    {
        return $this->hasSizes() ? (int) collect($this->sizes)->min('price') : $this->price;
    }

    // shape the front-end script expects
    public function toMenuItem(): array
    {
        return [
            'id' => $this->slug,
            'c' => $this->category,
            'n' => $this->t('name'),
            'l' => $this->t('tagline') ?? '',
            'sizes' => $this->hasSizes()
                ? collect($this->sizes)->map(fn ($s) => ['k' => $s['code'], 'n' => $this->sizeName($s['code']), 'p' => (int) $s['price']])->values()
                : null,
            'p' => $this->price,
            'img' => $this->image ? asset($this->image) : null,
        ];
    }
}
