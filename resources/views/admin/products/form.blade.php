@extends('admin.layout', ['title' => $product->exists ? __('تعديل :name', ['name' => $product->t('name')]) : __('منتج جديد'), 'back' => route('admin.products.index')])

@section('crumb')
 <a href="{{ route('admin.products.index') }}" class="hover:underline">{{ __('المنيو') }}</a>
@endsection

@section('content')
@php
 $sized = old('pricing', $product->exists ? ($product->hasSizes() ? 'sizes' : 'single') : 'sizes') === 'sizes';
 $sizes = old('sizes', $product->sizes ?: [['code' => 's', 'ar' => __('صغير'), 'en' => 'Small'], ['code' => 'r', 'ar' => __('عادي'), 'en' => 'Regular']]);
@endphp
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid gap-6 lg:grid-cols-3">
 @csrf
 @if ($product->exists) @method('PUT') @endif

 <div class="space-y-6 lg:col-span-2">
  <section class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('المعلومات') }}</h2>
   @include('admin._field', ['model' => $product, 'name' => 'name_ar', 'label' => __('الاسم بالعربي')])
   @include('admin._field', ['model' => $product, 'name' => 'name_en', 'label' => __('الاسم بالإنجليزي'), 'dir' => 'ltr'])
   @include('admin._field', ['model' => $product, 'name' => 'tagline_ar', 'label' => __('وصف قصير بالعربي')])
   @include('admin._field', ['model' => $product, 'name' => 'tagline_en', 'label' => __('وصف قصير بالإنجليزي'), 'dir' => 'ltr'])
   <label class="block"><span class="label">{{ __('التصنيف') }}</span>
    <select name="category" class="input">
     @foreach (['classic' => __('كلاسيك'), 'signature' => __('مميّز (بالحشوات)'), 'cake' => __('كيك')] as $value => $text)
      <option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $text }}</option>
     @endforeach
    </select></label>
   @include('admin._field', ['model' => $product, 'name' => 'slug', 'label' => __('رمز قصير بالإنجليزي'), 'dir' => 'ltr', 'hint' => __('اختياري، لو تركتيه فاضي ينسوى من الاسم الإنجليزي')])
  </section>

  <section class="card">
   <h2 class="card-title">{{ __('السعر') }}</h2>
   <div class="mb-4 flex gap-4 text-sm font-semibold">
    <label class="flex items-center gap-2"><input type="radio" name="pricing" value="sizes" @checked($sized) data-pricing> {{ __('أحجام بأسعار مختلفة') }}</label>
    <label class="flex items-center gap-2"><input type="radio" name="pricing" value="single" @checked(! $sized) data-pricing> {{ __('سعر واحد') }}</label>
   </div>

   <div id="pSizes" @unless ($sized) hidden @endunless>
    <div class="mb-2 grid grid-cols-[1fr_1fr_110px_40px] gap-2 text-xs font-bold text-brown"><span>{{ __('اسم الحجم') }}</span><span>{{ __('بالإنجليزي') }}</span><span>{{ __('السعر (ر.س)') }}</span><span></span></div>
    <div id="sizeRows" class="space-y-2">
     @foreach ($sizes as $i => $size)
      <div class="grid grid-cols-[1fr_1fr_110px_40px] gap-2" data-size-row>
       <input type="hidden" name="sizes[{{ $i }}][code]" value="{{ $size['code'] ?? '' }}">
       <input name="sizes[{{ $i }}][ar]" value="{{ $size['ar'] ?? '' }}" placeholder="{{ __('مثلاً: وسط') }}" class="input" aria-label="{{ __('اسم الحجم') }}">
       <input name="sizes[{{ $i }}][en]" value="{{ $size['en'] ?? '' }}" placeholder="Medium" dir="ltr" class="input" aria-label="{{ __('الاسم بالإنجليزي') }}">
       <input name="sizes[{{ $i }}][price]" type="number" min="1" value="{{ $size['price'] ?? '' }}" class="input" aria-label="{{ __('السعر') }}">
       <button type="button" class="btn-danger px-2" data-remove-size aria-label="{{ __('حذف الحجم') }}">@include('admin._icon', ['name' => 'trash', 'class' => 'size-4'])</button>
      </div>
     @endforeach
    </div>
    <button type="button" class="btn-ghost mt-3" data-add-size>@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('إضافة حجم') }}</button>
    <p class="hint">{{ __('تقدرين تضيفين لين ٦ أحجام، مثل: صغير، وسط، كبير. العميل يختار منها في الموقع.') }}</p>
   </div>

   <div id="pOne" @if ($sized) hidden @endif>
    @include('admin._field', ['model' => $product, 'name' => 'price', 'label' => __('السعر (ر.س)'), 'type' => 'number', 'attrs' => 'min=1', 'class' => 'max-w-xs'])
   </div>
  </section>
 </div>

 <div class="space-y-6">
  <section class="card">
   <h2 class="card-title">{{ __('الصورة') }}</h2>
   <img id="imgPrev" src="{{ $product->image ? asset($product->image) : '' }}" alt="" @class(['mb-3 aspect-square w-full rounded-2xl bg-cream object-contain p-3', 'hidden' => ! $product->image])>
   <input type="file" name="image_file" accept="image/*" data-preview="imgPrev" class="block w-full text-sm file:me-3 file:rounded-lg file:border-0 file:bg-deep file:px-3 file:py-1.5 file:text-paper">
   <span class="hint">{{ __('PNG أو WebP بخلفية شفافة يطلع أحلى.') }}</span>
  </section>
  <section class="card space-y-4">
   @include('admin._toggle', ['name' => 'is_active', 'label' => __('ظاهر في المنيو'), 'checked' => old('is_active', $product->is_active)])
   @include('admin._field', ['model' => $product, 'name' => 'sort', 'label' => __('الترتيب'), 'type' => 'number', 'attrs' => 'min=0'])
  </section>
  <button class="btn-accent w-full py-3">{{ $product->exists ? __('حفظ التعديلات') : __('إضافة للمنيو') }}</button>
 </div>
</form>
@endsection
