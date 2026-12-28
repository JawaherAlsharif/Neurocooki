<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Extra;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        return view('admin.products.index', [
            'products' => Product::withSum('orderItems as sold', 'quantity')->orderBy('sort')->get(),
            'extras' => Extra::orderBy('id')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', ['product' => new Product(['category' => 'classic', 'is_active' => true, 'sort' => Product::max('sort') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Product::create($this->data($request));

        return redirect()->route('admin.products.index')->with('status', 'تمت إضافة المنتج للمنيو');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', compact('product'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $product->update($this->data($request, $product));

        return redirect()->route('admin.products.index')->with('status', 'تم حفظ المنتج');
    }

    public function destroy(Product $product): RedirectResponse
    {
        // old orders keep the item name, so deleting is safe
        $this->deleteImage($product->image);
        $product->delete();

        return redirect()->route('admin.products.index')->with('status', 'تم حذف المنتج');
    }

    private function data(Request $request, ?Product $product = null): array
    {
        $sized = $request->input('pricing') === 'sizes';

        $data = $request->validate([
            'name_ar' => ['required', 'string', 'max:60'],
            'name_en' => ['required', 'string', 'max:60'],
            'slug' => ['required', 'alpha_dash', 'max:20', Rule::unique('products')->ignore($product)],
            'category' => ['required', Rule::in(Product::CATEGORIES)],
            'tagline_ar' => ['nullable', 'string', 'max:160'],
            'tagline_en' => ['nullable', 'string', 'max:160'],
            'sizes' => [$sized ? 'required' : 'nullable', 'array', 'min:1', 'max:6'],
            'sizes.*.code' => ['nullable', 'alpha_dash', 'max:20'],
            'sizes.*.ar' => ['required_with:sizes', 'string', 'max:30'],
            'sizes.*.en' => ['nullable', 'string', 'max:30'],
            'sizes.*.price' => ['required_with:sizes', 'integer', 'min:1'],
            'price' => [$sized ? 'nullable' : 'required', 'integer', 'min:1'],
            'sort' => ['required', 'integer', 'min:0'],
            'image_file' => [$product?->image ? 'nullable' : 'required', 'image', 'max:4096'],
        ], [
            'slug.unique' => 'الرمز مستخدم لمنتج ثاني',
            'sizes.required' => 'أضيفي حجم واحد على الأقل',
            'sizes.*.ar.required_with' => 'اكتبي اسم كل حجم',
            'sizes.*.price.required_with' => 'اكتبي سعر كل حجم',
            'image_file.required' => 'ارفعي صورة للمنتج',
        ]);

        // keep only the price type that was chosen
        if ($sized) {
            $data['price'] = null;
            $data['sizes'] = $this->cleanSizes($data['sizes']);
        } else {
            $data['sizes'] = null;
        }

        $data['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('image_file')) {
            $this->deleteImage($product?->image);
            $data['image'] = 'storage/'.$request->file('image_file')->store('menu', 'public');
        }
        unset($data['image_file']);

        return $data;
    }

    // every size keeps a short code, carts and old orders point to it
    private function cleanSizes(array $sizes): array
    {
        $used = [];

        return collect($sizes)->values()->map(function ($size, $i) use (&$used) {
            $code = $size['code'] ?? null ?: 'z'.($i + 1);
            while (in_array($code, $used, true)) {
                $code .= 'x';
            }
            $used[] = $code;

            return [
                'code' => $code,
                'ar' => trim($size['ar']),
                'en' => trim($size['en'] ?? '') ?: trim($size['ar']),
                'price' => (int) $size['price'],
            ];
        })->all();
    }

    // only remove files we uploaded, not the seeded ones in public/images
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'storage/')) {
            Storage::disk('public')->delete(substr($path, 8));
        }
    }
}
