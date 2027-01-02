@extends('admin.layout', ['title' => __('الجدول الدوري')])

@section('actions')
 <a href="{{ route('admin.events.create') }}" class="btn-accent">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('فعالية جديدة') }}</a>
@endsection

@section('content')
<p class="mb-4 text-sm text-brown">{{ __('كل فعالية عنصر في الجدول الدوري بالموقع. اضغطي العنصر في الموقع يفتح بطاقة التفاصيل والصورة.') }}</p>
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
 @foreach ($events as $event)
  <div class="flex gap-3 card">
   <div class="grid h-16 w-16 shrink-0 place-items-center rounded-xl text-2xl font-bold text-white" style="background: {{ $event->color }}">{{ $event->symbol }}</div>
   <div class="min-w-0 flex-1">
    <div class="text-xs text-brown">#{{ $event->number }} · {{ __('عمود :n', ['n' => $event->col]) }} · {{ __('صف :n', ['n' => $event->row]) }}</div>
    <div class="font-bold">{{ $event->t('name') }}</div>
    <div class="text-xs text-brown">{{ $event->image ? __('فيها صورة') : __('بدون صورة') }}{{ $event->place_ar ? '' : ' · '.__('التفاصيل ناقصة') }}</div>
    <div class="mt-2 flex gap-3 text-sm">
     <a href="{{ route('admin.events.edit', $event) }}" class="font-semibold underline">{{ __('تعديل') }}</a>
     <form method="POST" action="{{ route('admin.events.destroy', $event) }}" data-confirm="{{ __('تحذفين :name؟', ['name' => $event->t('name')]) }}">@csrf @method('DELETE')<button class="text-red-700 underline">{{ __('حذف') }}</button></form>
    </div>
   </div>
  </div>
 @endforeach
</div>
@endsection
