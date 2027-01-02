@extends('admin.layout', ['title' => __('باقات الرعاية')])

@section('actions')
 <a href="{{ route('admin.terms.index') }}" class="btn-ghost">{{ __('الشروط والأحكام') }}</a>
 <a href="{{ route('admin.packages.create') }}" class="btn-accent">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('باقة جديدة') }}</a>
@endsection

@section('content')
<p class="mb-4 text-sm text-brown">{{ __('الحاسبة في الموقع تختار الباقة حسب إجمالي عدد الكوكيز. أقل من أصغر باقة = طلب عادي، وأكبر من أكبر باقة = عرض سعر خاص.') }}</p>
<div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
 @forelse ($packages as $package)
  <article @class(['card relative', 'opacity-60' => ! $package->is_active])>
   <span class="absolute inset-y-5 start-0 w-1.5 rounded-e-full" style="background: {{ $package->color }}"></span>
   <div class="flex items-start justify-between gap-2">
    <div><p class="font-mono text-[11px] font-bold tracking-widest text-brown/70">{{ $package->eyebrow }}</p><h3 class="text-lg font-bold">{{ $package->t('name') }}</h3></div>
    @if ($package->is_featured)<span class="badge bg-orange text-choc">{{ __('الأوفر') }}</span>@endif
   </div>
   <p class="mt-2 font-mono text-2xl font-bold" dir="ltr" style="text-align:right">{{ $package->min_qty }} – {{ $package->max_qty }} <span class="font-sans text-sm text-brown">{{ __('كوكيز') }}</span></p>
   <div class="mt-3 grid grid-cols-2 gap-2 text-sm">
    <div class="rounded-xl bg-cream p-2 text-center"><p class="text-xs text-brown">{{ __('كلاسيك') }}</p><p class="font-bold">{{ rtrim(rtrim(number_format($package->price_classic, 2), '0'), '.') }} {{ __('ر.س') }}</p></div>
    <div class="rounded-xl bg-cream p-2 text-center"><p class="text-xs text-brown">{{ __('بالحشوات') }}</p><p class="font-bold">{{ rtrim(rtrim(number_format($package->price_filled, 2), '0'), '.') }} {{ __('ر.س') }}</p></div>
   </div>
   <ul class="mt-3 list-inside list-disc text-sm text-brown">@foreach (lines($package->t('highlights')) as $l)<li>{{ $l }}</li>@endforeach</ul>
   <div class="mt-4 flex gap-2 border-t border-sand/70 pt-3">
    <a href="{{ route('admin.packages.edit', $package) }}" class="btn-ghost flex-1 py-1.5">{{ __('تعديل') }}</a>
    <form method="POST" action="{{ route('admin.packages.destroy', $package) }}" data-confirm="{{ __('تحذفين :name؟', ['name' => $package->t('name')]) }}">@csrf @method('DELETE')<button class="btn-danger py-1.5" aria-label="{{ __('حذف') }}">@include('admin._icon', ['name' => 'trash', 'class' => 'size-4'])</button></form>
   </div>
  </article>
 @empty
  <div class="card text-center text-brown md:col-span-3">{{ __('ما في باقات. أضيفي أول باقة.') }}</div>
 @endforelse
</div>
@endsection
