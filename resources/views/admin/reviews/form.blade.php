@extends('admin.layout', ['title' => $review->exists ? __('تعديل') : __('إضافة للوح'), 'back' => route('admin.reviews.index')])

@section('crumb')
 <a href="{{ route('admin.reviews.index') }}" class="hover:underline">{{ __('لوح التجارب') }}</a>
@endsection

@section('content')


<form method="POST" enctype="multipart/form-data" action="{{ $review->exists ? route('admin.reviews.update', $review) : route('admin.reviews.store') }}" class="grid gap-4 card sm:grid-cols-2">
 @csrf
 @if ($review->exists) @method('PUT') @endif
 <fieldset class="flex gap-4 sm:col-span-2">
  <legend class="text-sm font-semibold">{{ __('النوع') }}</legend>
  <label class="flex items-center gap-2"><input type="radio" name="type" value="message" @checked(old('type', $review->type) === 'message')> {{ __('رسالة') }}</label>
  <label class="flex items-center gap-2"><input type="radio" name="type" value="photo" @checked(old('type', $review->type) === 'photo')> {{ __('صورة') }}</label>
 </fieldset>
 @include('admin._field', ['model' => $review, 'name' => 'body_ar', 'label' => __('النص (أو تعليق الصورة)'), 'type' => 'textarea'])
 @include('admin._field', ['model' => $review, 'name' => 'body_en', 'label' => 'English text', 'type' => 'textarea', 'dir' => 'ltr'])
 @include('admin._field', ['model' => $review, 'name' => 'source_ar', 'label' => __('المصدر (مثلاً: من استبيان آرائكم)')])
 @include('admin._field', ['model' => $review, 'name' => 'source_en', 'label' => 'Source', 'dir' => 'ltr'])
 @include('admin._field', ['model' => $review, 'name' => 'color', 'label' => __('لون الورقة'), 'type' => 'color'])
 @include('admin._field', ['model' => $review, 'name' => 'sort', 'label' => __('الترتيب'), 'type' => 'number'])
 <label class="block sm:col-span-2"><span class="text-sm font-semibold">{{ __('الصورة (للنوع صورة)') }}</span>
  <input type="file" name="image_file" accept="image/*" class="mt-1 block w-full text-sm">
  @if ($review->image)<img src="{{ asset($review->image) }}" alt="" class="mt-3 h-32 rounded-lg object-cover">@endif
 </label>
 <label class="flex items-center gap-2"><input type="checkbox" name="is_visible" value="1" @checked(old('is_visible', $review->is_visible))> {{ __('ظاهر في الموقع') }}</label>
 <div class="sm:col-span-2"><button class="btn-accent">{{ __('حفظ') }}</button></div>
</form>
@endsection
