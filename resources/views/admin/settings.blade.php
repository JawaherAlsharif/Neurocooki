@extends('admin.layout', ['title' => __('إعدادات المتجر')])

@section('content')
@php
 $v = fn ($k) => old($k, $s[$k] ?? '');
 $f = function ($name, $label, $opts = []) use ($v) {
     return view('admin._setting', ['name' => $name, 'label' => $label, 'value' => $v($name)] + $opts)->render();
 };
@endphp
<form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-6 lg:grid-cols-[220px_1fr]">
 @csrf @method('PUT')
 <nav class="hidden lg:block">
  <div class="sticky top-24 space-y-1 text-sm font-semibold">
   @foreach (['orders' => __('استقبال الطلبات'), 'bank' => __('الحساب البنكي'), 'contact' => __('التواصل'), 'texts' => __('نصوص الموقع'), 'about' => __('من نحن')] as $id => $label)
    <a href="#{{ $id }}" class="block rounded-lg px-3 py-2 text-brown hover:bg-paper hover:text-choc">{{ $label }}</a>
   @endforeach
  </div>
 </nav>

 <div class="space-y-6">
  <section id="orders" class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('استقبال الطلبات') }}</h2>
   <div class="sm:col-span-2 rounded-xl bg-cream p-4">
    @include('admin._toggle', ['name' => 'accepting_orders', 'label' => __('المتجر يستقبل طلبات'), 'checked' => $v('accepting_orders') === '1'])
    <p class="hint">{{ __('لو قفلتيه، الناس يقدرون يتصفحون بس زر إتمام الطلب يطلع لهم إن الطلبات متوقفة مؤقتاً (مثلاً وقت الإجازات).') }}</p>
   </div>
   {!! $f('notice_days', __('أقل مدة قبل التوصيل (بالأيام)'), ['type' => 'number', 'attrs' => 'min=0 max=30', 'hint' => __('الموقع ما يسمح باختيار تاريخ أقرب من كذا.')]) !!}
   {!! $f('deposit_percent', __('نسبة العربون للرعايات (%)'), ['type' => 'number', 'attrs' => 'min=0 max=100']) !!}
  </section>

  <section id="bank" class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('الحساب البنكي') }} <span class="text-xs font-normal text-brown">{{ __('يظهر للعميل في خطوة الدفع') }}</span></h2>
   {!! $f('bank_name', __('اسم البنك')) !!}
   {!! $f('bank_holder', __('اسم صاحب الحساب')) !!}
   {!! $f('bank_iban', __('رقم الآيبان'), ['dir' => 'ltr', 'placeholder' => 'SA0000000000000000000000', 'class' => 'sm:col-span-2', 'hint' => __('لو تركتيه فاضي يطلع للعميل نص بديل بدل بيانات الحساب.')]) !!}
  </section>

  <section id="contact" class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('التواصل والحسابات') }}</h2>
   {!! $f('whatsapp', __('رقم الواتساب'), ['dir' => 'ltr', 'placeholder' => '05xxxxxxxx']) !!}
   {!! $f('email', __('الإيميل'), ['dir' => 'ltr', 'type' => 'email']) !!}
   {!! $f('instagram', __('انستقرام'), ['dir' => 'ltr', 'hint' => __('اسم الحساب بدون @')]) !!}
   {!! $f('tiktok', __('تيك توك'), ['dir' => 'ltr']) !!}
   {!! $f('x', __('إكس'), ['dir' => 'ltr']) !!}
   {!! $f('linktree', 'Linktree', ['dir' => 'ltr']) !!}
  </section>

  <section id="texts" class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('نصوص الموقع') }}</h2>
   {!! $f('announcement_ar', __('شريط الإعلان أعلى الموقع'), ['hint' => __('اتركيه فاضي لو ما تبين شريط')]) !!}
   {!! $f('announcement_en', 'Announcement bar', ['dir' => 'ltr']) !!}
   {!! $f('delivery_note_ar', __('ملاحظة التوصيل في صفحة الطلب'), ['type' => 'textarea', 'rows' => 2]) !!}
   {!! $f('delivery_note_en', 'Delivery note at checkout', ['type' => 'textarea', 'rows' => 2, 'dir' => 'ltr']) !!}
  </section>

  <section id="about" class="card grid gap-4 sm:grid-cols-2">
   <h2 class="card-title sm:col-span-2">{{ __('قسم من نحن') }}</h2>
   {!! $f('about_p1_ar', __('الفقرة الأولى'), ['type' => 'textarea', 'rows' => 5]) !!}
   {!! $f('about_p1_en', 'First paragraph', ['type' => 'textarea', 'rows' => 5, 'dir' => 'ltr']) !!}
   {!! $f('about_p2_ar', __('الفقرة الثانية'), ['type' => 'textarea', 'rows' => 3]) !!}
   {!! $f('about_p2_en', 'Second paragraph', ['type' => 'textarea', 'rows' => 3, 'dir' => 'ltr']) !!}
   {!! $f('about_quote_ar', __('الاقتباس'), ['type' => 'textarea', 'rows' => 2]) !!}
   {!! $f('about_quote_en', 'Quote', ['type' => 'textarea', 'rows' => 2, 'dir' => 'ltr']) !!}
  </section>

  <div class="sticky bottom-4 flex justify-end"><button class="btn-accent px-8 py-3 shadow-lg">{{ __('حفظ الإعدادات') }}</button></div>
 </div>
</form>
@endsection
