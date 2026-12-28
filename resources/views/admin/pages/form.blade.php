@extends('admin.layout', ['title' => $page->title_ar, 'back' => route('admin.pages.index')])

@section('crumb')
 <a href="{{ route('admin.pages.index') }}" class="hover:underline">صفحات السياسات</a>
@endsection

@section('actions')
 <a href="{{ route('home') }}#/{{ $page->slug }}" target="_blank" class="btn-ghost">@include('admin._icon', ['name' => 'external', 'class' => 'size-4']) شوفها في الموقع</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.pages.update', $page) }}" class="space-y-6">
 @csrf @method('PUT')
 <section class="card grid gap-4 sm:grid-cols-2">
  @include('admin._field', ['model' => $page, 'name' => 'title_ar', 'label' => 'العنوان'])
  @include('admin._field', ['model' => $page, 'name' => 'title_en', 'label' => 'Title', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $page, 'name' => 'intro_ar', 'label' => 'سطر فوق البنود (اختياري)'])
  @include('admin._field', ['model' => $page, 'name' => 'intro_en', 'label' => 'Intro line', 'dir' => 'ltr'])
 </section>
 <section class="card grid gap-4 sm:grid-cols-2">
  <h2 class="card-title sm:col-span-2">البنود المرقّمة</h2>
  @include('admin._field', ['model' => $page, 'name' => 'items_ar', 'label' => 'البنود', 'type' => 'textarea', 'rows' => 8, 'hint' => 'كل بند في سطر. العنوان الغامق ثم | ثم التفاصيل، مثل: البيض | مسبب شائع للحساسية.'])
  @include('admin._field', ['model' => $page, 'name' => 'items_en', 'label' => 'Items', 'type' => 'textarea', 'rows' => 8, 'dir' => 'ltr', 'hint' => 'One per line: Bold title | details'])
 </section>
 <section class="card grid gap-4 sm:grid-cols-2">
  <h2 class="card-title sm:col-span-2">صندوق الملاحظات</h2>
  @include('admin._field', ['model' => $page, 'name' => 'notes_title_ar', 'label' => 'عنوان الصندوق'])
  @include('admin._field', ['model' => $page, 'name' => 'notes_title_en', 'label' => 'Box title', 'dir' => 'ltr'])
  @include('admin._field', ['model' => $page, 'name' => 'notes_ar', 'label' => 'الملاحظات', 'type' => 'textarea', 'rows' => 4, 'hint' => 'كل ملاحظة في سطر'])
  @include('admin._field', ['model' => $page, 'name' => 'notes_en', 'label' => 'Notes', 'type' => 'textarea', 'rows' => 4, 'dir' => 'ltr'])
 </section>
 <button class="btn-accent px-8 py-3">حفظ الصفحة</button>
</form>
@endsection
