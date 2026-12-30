<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = ['pending', 'on_hold', 'confirmed', 'baking', 'out_for_delivery', 'delivered', 'cancelled'];

    // why a receipt was put on hold
    public const HOLD_REASONS = ['unclear', 'short', 'missing', 'other'];

    // the order a customer sees in the tracking timeline
    public const STEPS = ['pending', 'confirmed', 'baking', 'out_for_delivery', 'delivered'];

    protected $fillable = [
        'code', 'name', 'phone', 'district', 'address', 'notes', 'delivery_date',
        'payment_method', 'receipt_path', 'total', 'status', 'locale',
        'hold_reason', 'hold_note', 'held_at',
    ];

    protected function casts(): array
    {
        return ['delivery_date' => 'date', 'held_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            $order->code ??= static::newCode();
        });
    }

    public static function newCode(): string
    {
        do {
            $code = 'NC-'.Str::upper(Str::random(5));
        } while (static::where('code', $code)->exists());

        return $code;
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'pending' => __('استلمنا الطلب'),
            'on_hold' => __('موقوف: مشكلة في الإيصال'),
            'confirmed' => __('تأكد التحويل'),
            'baking' => __('في الفرن'),
            'out_for_delivery' => __('مع المندوب'),
            'delivered' => __('وصل الطلب'),
            'cancelled' => __('ملغي'),
            default => $status,
        };
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function isOnHold(): bool
    {
        return $this->status === 'on_hold';
    }

    public static function holdReasonLabel(?string $reason, ?string $locale = null): string
    {
        return match ($reason) {
            'unclear' => __('الإيصال غير واضح أو الصورة غلط', [], $locale),
            'short' => __('المبلغ المحوّل أقل من المجموع', [], $locale),
            'missing' => __('ما وصلنا التحويل للحين', [], $locale),
            default => __('سبب آخر', [], $locale),
        };
    }

    // the reason as the customer reads it, with the team's note if there is one
    public function holdText(?string $locale = null): string
    {
        $text = $this->hold_reason === 'other' ? '' : static::holdReasonLabel($this->hold_reason, $locale);

        return trim($text.($text && $this->hold_note ? ' · ' : '').$this->hold_note);
    }

    public function stepIndex(): int
    {
        // a held order is still waiting at the first step
        if ($this->isOnHold()) {
            return 0;
        }

        return (int) array_search($this->status, self::STEPS, true);
    }

    // cart lines for "order again", skipping anything no longer sold
    /**
     * Order lines with each cake's add-ons kept together: the cake first, then its add-ons.
     */
    public function itemGroups(): Collection
    {
        return $this->items->groupBy(fn (OrderItem $i) => $i->group_no ? 'g'.$i->group_no : 'i'.$i->id)->values();
    }

    public function reorderItems(): array
    {
        return $this->items()->with(['product', 'extra'])->get()
            ->map(function (OrderItem $item) {
                $product = $item->product;
                if ($product?->is_active) {
                    // a size that was removed since can't be ordered again
                    if ($product->hasSizes() && ! $product->size($item->size_code)) {
                        return null;
                    }

                    return ['key' => $product->slug.($product->hasSizes() ? '~'.$item->size_code : ''), 'qty' => $item->quantity] + array_filter(['g' => $item->group_no]);
                }

                if ($item->extra?->is_active) {
                    return ['key' => 'x'.$item->extra->id, 'qty' => $item->quantity, 'note' => $item->note] + array_filter(['g' => $item->group_no]);
                }

                return null;
            })
            ->filter()->values()->all();
    }

    public function getRouteKeyName(): string
    {
        return 'code';
    }
}
