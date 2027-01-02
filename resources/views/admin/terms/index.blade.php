@extends('admin.layout', ['title' => __('الشروط والأحكام'), 'back' => route('admin.packages.index')])

@section('crumb')
 <a href="{{ route('admin.packages.index') }}" class="hover:underline">{{ __('باقات الرعاية') }}</a>
@endsection

@section('content')
<p class="mb-4 text-sm text-brown">{{ __('تظهر في الموقع تحت "الشروط والأحكام" في قسم الرعايات، بنفس الترتيب.') }}</p>
<div class="space-y-3">
 @foreach ($terms as $term)
  <details class="card group p-0" @if ($errors->any() && old('id') == $term->id) open @endif>
   <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4">
    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-orange/30 font-mono font-bold">{{ $loop->iteration }}</span>
    <span class="flex-1 font-bold">{{ $term->t('title') }}</span>
    <span class="flex gap-1">
     @unless ($loop->first)<button form="up-{{ $term->id }}" class="rounded-lg p-1 hover:bg-cream" aria-label="{{ __('لفوق') }}">@include('admin._icon', ['name' => 'up', 'class' => 'size-4'])</button>@endunless
     @unless ($loop->last)<button form="down-{{ $term->id }}" class="rounded-lg p-1 hover:bg-cream" aria-label="{{ __('لتحت') }}">@include('admin._icon', ['name' => 'down', 'class' => 'size-4'])</button>@endunless
    </span>
    <span class="text-xs font-semibold text-brown underline">{{ __('تعديل') }}</span>
   </summary>
   <form method="POST" action="{{ route('admin.terms.update', $term) }}" class="grid gap-4 border-t border-sand px-5 py-4 sm:grid-cols-2">
    @csrf @method('PUT') <input type="hidden" name="id" value="{{ $term->id }}">
    @include('admin._field', ['model' => $term, 'name' => 'title_ar', 'label' => __('العنوان')])
    @include('admin._field', ['model' => $term, 'name' => 'title_en', 'label' => 'Title', 'dir' => 'ltr'])
    @include('admin._field', ['model' => $term, 'name' => 'body_ar', 'label' => __('النص'), 'type' => 'textarea', 'rows' => 4])
    @include('admin._field', ['model' => $term, 'name' => 'body_en', 'label' => 'Text', 'type' => 'textarea', 'rows' => 4, 'dir' => 'ltr'])
    <div class="flex gap-2 sm:col-span-2"><button class="btn-primary">{{ __('حفظ') }}</button><button form="del-{{ $term->id }}" class="btn-danger">{{ __('حذف البند') }}</button></div>
   </form>
   <form id="up-{{ $term->id }}" method="POST" action="{{ route('admin.terms.move', [$term, 'up']) }}">@csrf</form>
   <form id="down-{{ $term->id }}" method="POST" action="{{ route('admin.terms.move', [$term, 'down']) }}">@csrf</form>
   <form id="del-{{ $term->id }}" method="POST" action="{{ route('admin.terms.destroy', $term) }}" data-confirm="{{ __('تحذفين هذا البند؟') }}">@csrf @method('DELETE')</form>
  </details>
 @endforeach
</div>

<form method="POST" action="{{ route('admin.terms.store') }}" class="card mt-6 grid gap-4 sm:grid-cols-2">
 @csrf
 <h2 class="card-title sm:col-span-2">{{ __('بند جديد') }}</h2>
 @include('admin._field', ['model' => new \App\Models\Term, 'name' => 'title_ar', 'label' => __('العنوان')])
 @include('admin._field', ['model' => new \App\Models\Term, 'name' => 'title_en', 'label' => 'Title', 'dir' => 'ltr'])
 @include('admin._field', ['model' => new \App\Models\Term, 'name' => 'body_ar', 'label' => __('النص'), 'type' => 'textarea'])
 @include('admin._field', ['model' => new \App\Models\Term, 'name' => 'body_en', 'label' => 'Text', 'type' => 'textarea', 'dir' => 'ltr'])
 <div class="sm:col-span-2"><button class="btn-accent">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('إضافة البند') }}</button></div>
</form>
@endsection
