<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(): View
    {
        return view('admin.events.index', ['events' => Event::orderBy('number')->get()]);
    }

    public function create(): View
    {
        return view('admin.events.form', ['event' => new Event(['number' => Event::max('number') + 1, 'group' => 'uni', 'color' => '#844F3F'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Event::create($this->data($request));

        return redirect()->route('admin.events.index')->with('status', __('تمت إضافة الفعالية'));
    }

    public function edit(Event $event): View
    {
        return view('admin.events.form', compact('event'));
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        $event->update($this->data($request, $event));

        return redirect()->route('admin.events.index')->with('status', __('تم حفظ الفعالية'));
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return back()->with('status', __('تم حذف الفعالية'));
    }

    private function data(Request $request, ?Event $event = null): array
    {
        $data = $request->validate([
            'number' => ['required', 'integer', 'min:1', Rule::unique('events')->ignore($event)],
            'symbol' => ['required', 'string', 'max:3'],
            'name_ar' => ['required', 'string', 'max:120'],
            'name_en' => ['required', 'string', 'max:120'],
            'group' => ['required', Rule::in(Event::GROUPS)],
            'color' => ['required', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            // the notch sits in columns 3-6 of the first three rows
            'col' => ['required', 'integer', 'between:1,8'],
            'row' => ['required', 'integer', 'between:1,4'],
            'host_ar' => ['nullable', 'string', 'max:160'],
            'host_en' => ['nullable', 'string', 'max:160'],
            'place_ar' => ['nullable', 'string', 'max:160'],
            'place_en' => ['nullable', 'string', 'max:160'],
            'served_ar' => ['nullable', 'string', 'max:160'],
            'served_en' => ['nullable', 'string', 'max:160'],
            'note_ar' => ['nullable', 'string', 'max:255'],
            'note_en' => ['nullable', 'string', 'max:255'],
            'held_on' => ['nullable', 'date'],
            'image_file' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($data['row'] <= 3 && $data['col'] >= 3 && $data['col'] <= 6) {
            throw ValidationException::withMessages(['col' => __('هذا المكان محجوز لبطاقة التفاصيل، اختاري عمود ١، ٢، ٧ أو ٨')]);
        }

        $taken = Event::where('col', $data['col'])->where('row', $data['row'])
            ->when($event, fn ($q) => $q->whereKeyNot($event->id))->exists();
        if ($taken) {
            throw ValidationException::withMessages(['col' => __('في فعالية ثانية بنفس المكان')]);
        }

        if ($request->hasFile('image_file')) {
            $data['image'] = 'storage/'.$request->file('image_file')->store('events', 'public');
        }
        unset($data['image_file']);

        return $data;
    }
}
