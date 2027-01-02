<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(): View
    {
        return view('admin.reviews.index', ['reviews' => Review::orderBy('sort')->get()]);
    }

    public function create(): View
    {
        return view('admin.reviews.form', ['review' => new Review(['type' => 'message', 'color' => '#FFE07A', 'is_visible' => true, 'sort' => Review::max('sort') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Review::create($this->data($request));

        return redirect()->route('admin.reviews.index')->with('status', __('تمت الإضافة'));
    }

    public function edit(Review $review): View
    {
        return view('admin.reviews.form', compact('review'));
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        $review->update($this->data($request, $review));

        return redirect()->route('admin.reviews.index')->with('status', __('تم الحفظ'));
    }

    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('status', __('تم الحذف'));
    }

    private function data(Request $request, ?Review $review = null): array
    {
        $needsImage = $request->input('type') === 'photo' && ! $review?->image;

        $data = $request->validate([
            'type' => ['required', Rule::in(['message', 'photo'])],
            'body_ar' => ['required', 'string', 'max:300'],
            'body_en' => ['nullable', 'string', 'max:300'],
            'source_ar' => ['nullable', 'string', 'max:80'],
            'source_en' => ['nullable', 'string', 'max:80'],
            'color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'sort' => ['required', 'integer', 'min:0'],
            'image_file' => [$needsImage ? 'required' : 'nullable', 'image', 'max:4096'],
        ]);
        $data['is_visible'] = $request->boolean('is_visible');

        if ($request->hasFile('image_file')) {
            $data['image'] = 'storage/'.$request->file('image_file')->store('reviews', 'public');
        }
        unset($data['image_file']);

        return $data;
    }
}
