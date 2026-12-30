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

            // add-ons picked for a cake share its group number
            $group = isset($row['g']) ? (int) $row['g'] : null;

            if ($qty < 1 || $qty > 200 || ($group !== null && ($group < 1 || $group > 200))) {
                $this->fail();
            }

            $line = str_starts_with($key, 'x')
                ? $this->extraLine($key, $qty, $row['note'] ?? null)
                : $this->productLine($key, $qty);
            $lines[] = ['group_no' => $group] + $line;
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
            'note' => null,
            'quantity' => $qty,
            'unit_price' => $product->priceFor($size),
        ];
    }

    private function extraLine(string $key, int $qty, mixed $note): array
    {
        $extra = Extra::where('is_active', true)->find((int) substr($key, 1)) ?? $this->fail();

        // an add-on like sugar lettering needs the words to write, kept short
        $note = $extra->asks_text ? trim(strip_tags((string) $note)) : '';
        if ($extra->asks_text && $note === '') {
            $this->fail(__('اكتب الكلام اللي تبيه على الكيكة'));
        }
        if (mb_strlen($note) > Extra::TEXT_MAX) {
            $this->fail(__('الكتابة على الكيكة لازم تكون :n حرف أو أقل', ['n' => Extra::TEXT_MAX]));
        }

        return [
            'product_id' => null,
            'extra_id' => $extra->id,
            'name' => $extra->name_ar,
            'size' => null,
            'size_code' => null,
            'note' => $note ?: null,
            'quantity' => $qty,
            'unit_price' => $extra->price,
        ];
    }

    private function fail(?string $message = null): never
    {
        throw ValidationException::withMessages([
            'items' => $message ?? __('في مشكلة بالبوكس، حدّثي الصفحة وجربي مرة ثانية'),
        ]);
    }
}
