<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Term;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TermController extends Controller
{
    public function index(): View
    {
        return view('admin.terms.index', ['terms' => Term::orderBy('sort')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Term::create($this->data($request) + ['sort' => Term::max('sort') + 1]);

        return back()->with('status', __('تمت إضافة البند'));
    }

    public function update(Request $request, Term $term): RedirectResponse
    {
        $term->update($this->data($request));

        return back()->with('status', __('تم حفظ البند'));
    }

    public function destroy(Term $term): RedirectResponse
    {
        $term->delete();

        return back()->with('status', __('تم حذف البند'));
    }

    // move a term up or down the list
    public function move(Term $term, string $direction): RedirectResponse
    {
        $terms = Term::orderBy('sort')->get()->values();
        $i = $terms->search(fn ($t) => $t->is($term));
        $j = $direction === 'up' ? $i - 1 : $i + 1;

        if (isset($terms[$j])) {
            [$a, $b] = [$terms[$i]->sort, $terms[$j]->sort];
            $terms[$i]->update(['sort' => $b === $a ? $b + ($direction === 'up' ? -1 : 1) : $b]);
            $terms[$j]->update(['sort' => $a]);
        }

        return back();
    }

    private function data(Request $request): array
    {
        return $request->validate([
            'title_ar' => ['required', 'string', 'max:120'],
            'title_en' => ['required', 'string', 'max:120'],
            'body_ar' => ['required', 'string', 'max:2000'],
            'body_en' => ['required', 'string', 'max:2000'],
        ]);
    }
}
