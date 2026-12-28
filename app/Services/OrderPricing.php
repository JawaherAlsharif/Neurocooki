<?php

namespace App\Services;

use App\Models\Extra;
use App\Models\Product;
use Illuminate\Validation\ValidationException;

class OrderPricing
{
    /**
     * Turns the cart sent by the browser into order lines.
     * Prices always come from the database, never from the request.
     */
    public function lines(array $cart): array
    {
        $lines = [];

        foreach ($cart as $row) {
            $key = (string) ($row['key'] ?? '');
            $qty = (int) ($row['qty'] ?? 0);

            if ($qty < 1 || $qty > 200) {
                $this->fail();
            }

            $lines[] = str_starts_with($key, 'x')
                ? $this->extraLine($key, $qty)
                : $this->productLine($key, $qty);
        }

        if (! $lines) {
            $this->fail();
        }

        return $lines;
    }

    public function total(array $lines): int
    {
        return array_sum(array_map(fn ($l) => $l['unit_price'] * $l['quantity'], $lines));
    }

    private function productLine(string $key, int $qty): array
    {
        [$slug, $size] = array_pad(explode('~', $key, 2), 2, null);

        $product = Product::active()->where('slug', $slug)->first() ?? $this->fail();

        if ($product->hasSizes() && ! $product->size($size)) {
            $this->fail();
        }

        if (! $product->hasSizes()) {
            $size = null;
        }

        return [
            'product_id' => $product->id,
            'extra_id' => null,
            'name' => $product->name_ar,
            // the size name is kept as text, so old orders read right if sizes change
            'size' => $size ? $product->sizeName($size, 'ar') : null,
            'size_code' => $size,
            'quantity' => $qty,
            'unit_price' => $product->priceFor($size),
        ];
    }

    private function extraLine(string $key, int $qty): array
    {
        $extra = Extra::where('is_active', true)->find((int) substr($key, 1)) ?? $this->fail();

        return [
            'product_id' => null,
            'extra_id' => $extra->id,
            'name' => $extra->name_ar,
            'size' => null,
            'size_code' => null,
            'quantity' => $qty,
            'unit_price' => $extra->price,
        ];
    }

    private function fail(): never
    {
        throw ValidationException::withMessages([
            'items' => __('في مشكلة بالبوكس، حدّثي الصفحة وجربي مرة ثانية'),
        ]);
    }
}
