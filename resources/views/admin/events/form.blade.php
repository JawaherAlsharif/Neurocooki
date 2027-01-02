@extends('admin.layout', ['title' => $event->exists ? $event->t('name') : __('فعالية جديدة'), 'back' => route('admin.events.index')])

@section('crumb')
 <a href="{{ route('admin.events.index') }}" class="hover:underline">{{ __('الجدول الدوري') }}</a>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="space-y-6">
 @csrf
 @if ($event->exists) @method('PUT') @endif

 <section class="grid gap-4 card sm:grid-cols-4">
  <h2 class="font-bold sm:col-span-4">{{ __('العنصر') }}</h2>
  @include('admin._field', ['model' => $event, 'name' => 'number', 'label' => __('الرقم'), 'type' => 'number'])
  @include('admin._field', ['model' => $event, 'name' => 'symbol', 'label' => __('الرمز (حرفين)'), 'dir' => 'ltr', 'attrs' => 'maxlength=3'])
  <label class="block"><span class="text-sm font-semibold">{{ __('النوع') }}</span>
   <select name="group" class="mt-1 w-full input">
    @foreach (['uni' => __('جامعة'), 'fair' => __('معرض'), 'team' => __('فريق')] as $value => $text)
     <option value="{{ $value }}" @selected(old('group', $event->group) === $value)>{{ $text }}</option>
    @endforeach
   </select></label>
  @include('admin._field', ['model' => $event, 'name' => 'color', 'label' => __('اللون'), 'type' => 'color'])
  @include('admin._field', ['model' => $event, 'name' => 'col', 'label' => __('العمود (١ يمين … ٨ يسار)'), 'type' => 'number', 'attrs' => 'min=1 max=8'])
  @include('admin._field', ['model' => $event, 'name' => 'row', 'label' => __('الصف (١–٤)'), 'type' => 'number', 'attrs' => 'min=1 max=4'])
  @include('admin._field', ['model' => $event, 'name' => 'held_on', 'label' => __('تاريخ الفعالية'), 'type' => 'date'])
  <p class="self-end text-xs text-brown sm:col-span-1">{{ __('الأعمدة ٣–٦ في أول ٣ صفوف محجوزة لبطاقة التفاصيل.') }}</p>
 </section>

 <section class="grid gap-4 card sm:grid-cols-2">
  <h2 class="font-bold sm:col-span-2">{{ __('التفاصيل') }}</h2>
  @include('admin._field', ['model' => $event, 'name' => 'name_ar', 'label' => __('الاسم بالعربي')])
  @include('admin._field', ['model' => $event, 'name' => 'name_en', 'label' => __('الاسم بالإنجليزي'), 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'host_ar', 'label' => __('الجهة')])
  @include('admin._field', ['model' => $event, 'name' => 'host_en', 'label' => 'Host', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'place_ar', 'label' => __('المكان')])
  @include('admin._field', ['model' => $event, 'name' => 'place_en', 'label' => 'Venue', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'served_ar', 'label' => __('وش قدّمنا')])
  @include('admin._field', ['model' => $event, 'name' => 'served_en', 'label' => 'What we served', 'dir' => 'ltr'])
  <label class="block sm:col-span-2"><span class="text-sm font-semibold">{{ __('صورة المشاركة') }}</span>
   <input type="file" name="image_file" accept="image/*" class="mt-1 block w-full text-sm">
   @if ($event->image)<img src="{{ asset($event->image) }}" alt="" class="mt-3 h-32 rounded-lg object-cover">@endif
  </label>
 </section>

 <button class="btn-accent">{{ __('حفظ') }}</button>
</form>
@endsection
