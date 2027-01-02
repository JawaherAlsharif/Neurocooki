@extends('admin.layout', ['title' => $package->exists ? __('تعديل :name', ['name' => $package->t('name')]) : __('باقة جديدة'), 'back' => route('admin.packages.index')])

@section('crumb')
 <a href="{{ route('admin.packages.index') }}" class="hover:underline">{{ __('باقات الرعاية') }}</a>
@endsection

@section('content')
<form method="POST" action="{{ $package->exists ? route('admin.packages.update', $package) : route('admin.packages.store') }}" class="grid gap-6 lg:grid-cols-3">
 @csrf
 @if ($package->exists) @method('PUT') @endif
 <div class="space-y-6 lg:col-span-2">
  <section class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('الأساسيات') }}</h2>
   @include('admin._field', ['model' => $package, 'name' => 'name_ar', 'label' => __('اسم الباقة بالعربي')])
   @include('admin._field', ['model' => $package, 'name' => 'name_en', 'label' => __('بالإنجليزي'), 'dir' => 'ltr'])
   @include('admin._field', ['model' => $package, 'name' => 'min_qty', 'label' => __('من (عدد الكوكيز)'), 'type' => 'number', 'attrs' => 'min=1'])
   @include('admin._field', ['model' => $package, 'name' => 'max_qty', 'label' => __('إلى (عدد الكوكيز)'), 'type' => 'number', 'attrs' => 'min=1'])
   @include('admin._field', ['model' => $package, 'name' => 'price_classic', 'label' => __('سعر حبة الكلاسيك (ر.س)'), 'type' => 'number', 'attrs' => 'min=0 step=0.5'])
   @include('admin._field', ['model' => $package, 'name' => 'price_filled', 'label' => __('سعر حبة الحشوات (ر.س)'), 'type' => 'number', 'attrs' => 'min=0 step=0.5'])
  </section>
  <section class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('التفاصيل (تظهر في نافذة الباقة)') }}</h2>
   @include('admin._field', ['model' => $package, 'name' => 'flavors_ar', 'label' => __('تنوّع النكهات')])
   @include('admin._field', ['model' => $package, 'name' => 'flavors_en', 'label' => 'Flavours', 'dir' => 'ltr'])
   @include('admin._field', ['model' => $package, 'name' => 'serving_ar', 'label' => __('طريقة التقديم')])
   @include('admin._field', ['model' => $package, 'name' => 'serving_en', 'label' => 'Serving', 'dir' => 'ltr'])
   @include('admin._field', ['model' => $package, 'name' => 'bonus_ar', 'label' => __('ميزة إضافية (اختياري)')])
   @include('admin._field', ['model' => $package, 'name' => 'bonus_en', 'label' => 'Bonus', 'dir' => 'ltr'])
   @include('admin._field', ['model' => $package, 'name' => 'highlights_ar', 'label' => __('نقاط تظهر على البطاقة'), 'type' => 'textarea', 'hint' => __('كل نقطة في سطر')])
   @include('admin._field', ['model' => $package, 'name' => 'highlights_en', 'label' => 'Card highlights', 'type' => 'textarea', 'dir' => 'ltr', 'hint' => 'One per line'])
   @include('admin._field', ['model' => $package, 'name' => 'requirements_ar', 'label' => __('متطلبات الرعاية'), 'type' => 'textarea', 'rows' => 5, 'hint' => __('كل متطلب في سطر')])
   @include('admin._field', ['model' => $package, 'name' => 'requirements_en', 'label' => 'Requirements', 'type' => 'textarea', 'rows' => 5, 'dir' => 'ltr'])
  </section>
 </div>
 <div class="space-y-6">
  <section class="card space-y-4">
   @include('admin._toggle', ['name' => 'is_active', 'label' => __('ظاهرة في الموقع'), 'checked' => old('is_active', $package->is_active)])
   @include('admin._toggle', ['name' => 'is_featured', 'label' => __('شارة "الأوفر"'), 'checked' => old('is_featured', $package->is_featured)])
   @include('admin._field', ['model' => $package, 'name' => 'eyebrow', 'label' => __('عنوان صغير بالإنجليزي'), 'dir' => 'ltr', 'placeholder' => 'SMALL PACKAGE'])
   @include('admin._field', ['model' => $package, 'name' => 'color', 'label' => __('لون الكوكيز في البطاقة'), 'type' => 'color'])
   @include('admin._field', ['model' => $package, 'name' => 'sort', 'label' => __('الترتيب'), 'type' => 'number', 'attrs' => 'min=0'])
  </section>
  <button class="btn-accent w-full py-3">{{ $package->exists ? __('حفظ التعديلات') : __('إضافة الباقة') }}</button>
 </div>
</form>
@endsection
