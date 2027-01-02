<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('admin.pages.index', ['pages' => Page::orderBy('id')->get()]);
    }

    public function edit(Page $page): View
    {
        return view('admin.pages.form', compact('page'));
    }

    public function update(Request $request, Page $page): RedirectResponse
    {
        $page->update($request->validate([
            'title_ar' => ['required', 'string', 'max:120'], 'title_en' => ['required', 'string', 'max:120'],
            'intro_ar' => ['nullable', 'string', 'max:160'], 'intro_en' => ['nullable', 'string', 'max:160'],
            'items_ar' => ['nullable', 'string', 'max:5000'], 'items_en' => ['nullable', 'string', 'max:5000'],
            'notes_title_ar' => ['nullable', 'string', 'max:80'], 'notes_title_en' => ['nullable', 'string', 'max:80'],
            'notes_ar' => ['nullable', 'string', 'max:3000'], 'notes_en' => ['nullable', 'string', 'max:3000'],
        ]));

        return redirect()->route('admin.pages.index')->with('status', __('تم حفظ الصفحة'));
    }
}
