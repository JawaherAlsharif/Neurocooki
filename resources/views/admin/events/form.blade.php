@extends('admin.layout', ['title' => $event->exists ? $event->name_ar : 'فعالية جديدة', 'back' => route('admin.events.index')])

@section('crumb')
 <a href="{{ route('admin.events.index') }}" class="hover:underline">الجدول الدوري</a>
@endsection

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $event->exists ? route('admin.events.update', $event) : route('admin.events.store') }}" class="space-y-6">
 @csrf
 @if ($event->exists) @method('PUT') @endif

 <section class="grid gap-4 card sm:grid-cols-4">
  <h2 class="font-bold sm:col-span-4">العنصر</h2>
  @include('admin._field', ['model' => $event, 'name' => 'number', 'label' => 'الرقم', 'type' => 'number'])
  @include('admin._field', ['model' => $event, 'name' => 'symbol', 'label' => 'الرمز (حرفين)', 'dir' => 'ltr', 'attrs' => 'maxlength=3'])
  <label class="block"><span class="text-sm font-semibold">النوع</span>
   <select name="group" class="mt-1 w-full input">
    @foreach (['uni' => 'جامعة', 'fair' => 'معرض', 'team' => 'فريق'] as $value => $text)
     <option value="{{ $value }}" @selected(old('group', $event->group) === $value)>{{ $text }}</option>
    @endforeach
   </select></label>
  @include('admin._field', ['model' => $event, 'name' => 'color', 'label' => 'اللون', 'type' => 'color'])
  @include('admin._field', ['model' => $event, 'name' => 'col', 'label' => 'العمود (١ يمين … ٨ يسار)', 'type' => 'number', 'attrs' => 'min=1 max=8'])
  @include('admin._field', ['model' => $event, 'name' => 'row', 'label' => 'الصف (١–٤)', 'type' => 'number', 'attrs' => 'min=1 max=4'])
  @include('admin._field', ['model' => $event, 'name' => 'held_on', 'label' => 'تاريخ الفعالية', 'type' => 'date'])
  <p class="self-end text-xs text-brown sm:col-span-1">الأعمدة ٣–٦ في أول ٣ صفوف محجوزة لبطاقة التفاصيل.</p>
 </section>

 <section class="grid gap-4 card sm:grid-cols-2">
  <h2 class="font-bold sm:col-span-2">التفاصيل</h2>
  @include('admin._field', ['model' => $event, 'name' => 'name_ar', 'label' => 'الاسم بالعربي'])
  @include('admin._field', ['model' => $event, 'name' => 'name_en', 'label' => 'الاسم بالإنجليزي', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'host_ar', 'label' => 'الجهة'])
  @include('admin._field', ['model' => $event, 'name' => 'host_en', 'label' => 'Host', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'place_ar', 'label' => 'المكان'])
  @include('admin._field', ['model' => $event, 'name' => 'place_en', 'label' => 'Venue', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $event, 'name' => 'served_ar', 'label' => 'وش قدّمنا'])
  @include('admin._field', ['model' => $event, 'name' => 'served_en', 'label' => 'What we served', 'dir' => 'ltr'])
  <label class="block sm:col-span-2"><span class="text-sm font-semibold">صورة المشاركة</span>
   <input type="file" name="image_file" accept="image/*" class="mt-1 block w-full text-sm">
   @if ($event->image)<img src="{{ asset($event->image) }}" alt="" class="mt-3 h-32 rounded-lg object-cover">@endif
  </label>
 </section>

 <button class="btn-accent">حفظ</button>
</form>
@endsection
