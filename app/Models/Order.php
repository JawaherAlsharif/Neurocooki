<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Order extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'baking', 'out_for_delivery', 'delivered', 'cancelled'];

    // the order a customer sees in the tracking timeline
    public const STEPS = ['pending', 'confirmed', 'baking', 'out_for_delivery', 'delivered'];

    protected $fillable = [
        'code', 'name', 'phone', 'district', 'address', 'notes', 'delivery_date',
        'payment_method', 'receipt_path', 'total', 'status', 'locale',
    ];

    protected function casts(): array
    {
        return ['delivery_date' => 'date'];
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

    public function stepIndex(): int
    {
        return (int) array_search($this->status, self::STEPS, true);
    }

    // cart lines for "order again", skipping anything no longer sold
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

                    return ['key' => $product->slug.($product->hasSizes() ? '~'.$item->size_code : ''), 'qty' => $item->quantity];
                }

                if ($item->extra?->is_active) {
                    return ['key' => 'x'.$item->extra->id, 'qty' => $item->quantity];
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
