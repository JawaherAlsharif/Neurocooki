@extends('admin.layout', ['title' => __('صفحات السياسات')])

@section('content')
<p class="mb-4 text-sm text-brown">{{ __('الصفحات اللي تنفتح من الفوتر: التوصيل، طريقة الطلب، ومسببات الحساسية.') }}</p>
<div class="grid gap-4 md:grid-cols-3">
 @foreach ($pages as $page)
  <a href="{{ route('admin.pages.edit', $page) }}" class="card block transition hover:-translate-y-0.5 hover:border-brown/40">
   <p class="font-mono text-[11px] font-bold tracking-widest text-brown/70">{{ $page->eyebrow }}</p>
   <h3 class="mt-1 text-lg font-bold">{{ $page->t('title') }}</h3>
   <p class="mt-2 text-sm text-brown">{{ __(':items بنود · :notes ملاحظات', ['items' => count($page->items()), 'notes' => count(lines($page->notes_ar))]) }}</p>
   <p class="mt-3 text-xs text-brown/70">{{ __('آخر تعديل') }} {{ $page->updated_at->diffForHumans() }}</p>
  </a>
 @endforeach
</div>
@endsection
