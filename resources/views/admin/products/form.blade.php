@extends('admin.layout', ['title' => $product->exists ? 'تعديل '.$product->name_ar : 'منتج جديد', 'back' => route('admin.products.index')])

@section('crumb')
 <a href="{{ route('admin.products.index') }}" class="hover:underline">المنيو</a>
@endsection

@section('content')
@php
 $sized = old('pricing', $product->exists ? ($product->hasSizes() ? 'sizes' : 'single') : 'sizes') === 'sizes';
 $sizes = old('sizes', $product->sizes ?: [['code' => 's', 'ar' => 'صغير', 'en' => 'Small'], ['code' => 'r', 'ar' => 'عادي', 'en' => 'Regular']]);
@endphp
<form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="grid gap-6 lg:grid-cols-3">
 @csrf
 @if ($product->exists) @method('PUT') @endif

 <div class="space-y-6 lg:col-span-2">
  <section class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">المعلومات</h2>
   @include('admin._field', ['model' => $product, 'name' => 'name_ar', 'label' => 'الاسم بالعربي'])
   @include('admin._field', ['model' => $product, 'name' => 'name_en', 'label' => 'الاسم بالإنجليزي', 'dir' => 'ltr'])
   @include('admin._field', ['model' => $product, 'name' => 'tagline_ar', 'label' => 'وصف قصير بالعربي'])
   @include('admin._field', ['model' => $product, 'name' => 'tagline_en', 'label' => 'وصف قصير بالإنجليزي', 'dir' => 'ltr'])
   <label class="block"><span class="label">التصنيف</span>
    <select name="category" class="input">
     @foreach (['classic' => 'كلاسيك', 'signature' => 'مميّز (بالحشوات)', 'cake' => 'كيك'] as $value => $text)
      <option value="{{ $value }}" @selected(old('category', $product->category) === $value)>{{ $text }}</option>
     @endforeach
    </select></label>
   @include('admin._field', ['model' => $product, 'name' => 'slug', 'label' => 'رمز قصير بالإنجليزي', 'dir' => 'ltr', 'hint' => 'اختياري، لو تركتيه فاضي ينسوى من الاسم الإنجليزي'])
  </section>

  <section class="card">
   <h2 class="card-title">السعر</h2>
   <div class="mb-4 flex gap-4 text-sm font-semibold">
    <label class="flex items-center gap-2"><input type="radio" name="pricing" value="sizes" @checked($sized) data-pricing> أحجام بأسعار مختلفة</label>
    <label class="flex items-center gap-2"><input type="radio" name="pricing" value="single" @checked(! $sized) data-pricing> سعر واحد</label>
   </div>

   <div id="pSizes" @unless ($sized) hidden @endunless>
    <div class="mb-2 grid grid-cols-[1fr_1fr_110px_40px] gap-2 text-xs font-bold text-brown"><span>اسم الحجم</span><span>بالإنجليزي</span><span>السعر (ر.س)</span><span></span></div>
    <div id="sizeRows" class="space-y-2">
     @foreach ($sizes as $i => $size)
      <div class="grid grid-cols-[1fr_1fr_110px_40px] gap-2" data-size-row>
       <input type="hidden" name="sizes[{{ $i }}][code]" value="{{ $size['code'] ?? '' }}">
       <input name="sizes[{{ $i }}][ar]" value="{{ $size['ar'] ?? '' }}" placeholder="مثلاً: وسط" class="input" aria-label="اسم الحجم">
       <input name="sizes[{{ $i }}][en]" value="{{ $size['en'] ?? '' }}" placeholder="Medium" dir="ltr" class="input" aria-label="الاسم بالإنجليزي">
       <input name="sizes[{{ $i }}][price]" type="number" min="1" value="{{ $size['price'] ?? '' }}" class="input" aria-label="السعر">
       <button type="button" class="btn-danger px-2" data-remove-size aria-label="حذف الحجم">@include('admin._icon', ['name' => 'trash', 'class' => 'size-4'])</button>
      </div>
     @endforeach
    </div>
    <button type="button" class="btn-ghost mt-3" data-add-size>@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) إضافة حجم</button>
    <p class="hint">تقدرين تضيفين لين ٦ أحجام، مثل: صغير، وسط، كبير. العميل يختار منها في الموقع.</p>
   </div>

   <div id="pOne" @if ($sized) hidden @endif>
    @include('admin._field', ['model' => $product, 'name' => 'price', 'label' => 'السعر (ر.س)', 'type' => 'number', 'attrs' => 'min=1', 'class' => 'max-w-xs'])
   </div>
  </section>
 </div>

 <div class="space-y-6">
  <section class="card">
   <h2 class="card-title">الصورة</h2>
   <img id="imgPrev" src="{{ $product->image ? asset($product->image) : '' }}" alt="" @class(['mb-3 aspect-square w-full rounded-2xl bg-cream object-contain p-3', 'hidden' => ! $product->image])>
   <input type="file" name="image_file" accept="image/*" data-preview="imgPrev" class="block w-full text-sm file:me-3 file:rounded-lg file:border-0 file:bg-deep file:px-3 file:py-1.5 file:text-paper">
   <span class="hint">PNG أو WebP بخلفية شفافة يطلع أحلى.</span>
  </section>
  <section class="card space-y-4">
   @include('admin._toggle', ['name' => 'is_active', 'label' => 'ظاهر في المنيو', 'checked' => old('is_active', $product->is_active)])
   @include('admin._field', ['model' => $product, 'name' => 'sort', 'label' => 'الترتيب', 'type' => 'number', 'attrs' => 'min=0'])
  </section>
  <button class="btn-accent w-full py-3">{{ $product->exists ? 'حفظ التعديلات' : 'إضافة للمنيو' }}</button>
 </div>
</form>
@endsection
