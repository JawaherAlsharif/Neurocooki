@extends('admin.layout', ['title' => 'صفحات السياسات'])

@section('content')
<p class="mb-4 text-sm text-brown">الصفحات اللي تنفتح من الفوتر: التوصيل، طريقة الطلب، ومسببات الحساسية.</p>
<div class="grid gap-4 md:grid-cols-3">
 @foreach ($pages as $page)
  <a href="{{ route('admin.pages.edit', $page) }}" class="card block transition hover:-translate-y-0.5 hover:border-brown/40">
   <p class="font-mono text-[11px] font-bold tracking-widest text-brown/70">{{ $page->eyebrow }}</p>
   <h3 class="mt-1 text-lg font-bold">{{ $page->title_ar }}</h3>
   <p class="mt-2 text-sm text-brown">{{ count($page->items()) }} بنود · {{ count(lines($page->notes_ar)) }} ملاحظات</p>
   <p class="mt-3 text-xs text-brown/70">آخر تعديل {{ $page->updated_at->diffForHumans() }}</p>
  </a>
 @endforeach
</div>
@endsection
