@extends('admin.layout', ['title' => __('المنيو والإضافات')])

@section('actions')
 <a href="{{ route('admin.products.create') }}" class="btn-accent">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('منتج جديد') }}</a>
@endsection

@section('content')
@php $cats = ['classic' => __('كلاسيك'), 'signature' => __('مميّز'), 'cake' => __('كيك')]; @endphp
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
 @foreach ($products as $product)
  <article @class(['card flex flex-col gap-3', 'opacity-60' => ! $product->is_active])>
   <div class="flex gap-4">
    <img src="{{ asset($product->image) }}" alt="" class="size-20 rounded-2xl bg-cream object-contain p-1">
    <div class="min-w-0 flex-1">
     <div class="flex items-center gap-2"><h3 class="truncate font-bold">{{ $product->t('name') }}</h3><span class="badge bg-cream text-brown">{{ $cats[$product->category] ?? $product->category }}</span></div>
     <p class="text-sm text-brown/80" style="text-align:start">{{ app()->getLocale() === 'en' ? $product->name_ar : $product->name_en }}</p>
     <p class="mt-1 text-sm font-semibold">
      @if ($product->hasSizes()) {{ collect($product->sizes)->map(fn ($s) => (app()->getLocale() === 'en' && ($s['en'] ?? '') !== '' ? $s['en'] : $s['ar']).' '.$s['price'])->implode(' · ') }} {{ __('ر.س') }} @else {{ $product->price }} {{ __('ر.س') }} @endif
     </p>
    </div>
   </div>
   <div class="flex items-center justify-between border-t border-sand/70 pt-3 text-xs text-brown">
    <span>{{ __('انباع منه') }} {{ (int) $product->sold }} · @if ($product->is_active)<span class="text-green-700">{{ __('ظاهر') }}</span>@else<span>{{ __('مخفي') }}</span>@endif</span>
    <div class="flex gap-2">
     <a href="{{ route('admin.products.edit', $product) }}" class="btn-ghost py-1">{{ __('تعديل') }}</a>
     <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-confirm="{{ __('تحذفين :name من المنيو؟ الطلبات القديمة ما تتأثر.', ['name' => $product->t('name')]) }}">@csrf @method('DELETE')<button class="btn-danger py-1" aria-label="{{ __('حذف') }} {{ $product->name_ar }}">@include('admin._icon', ['name' => 'trash', 'class' => 'size-4'])</button></form>
    </div>
   </div>
  </article>
 @endforeach
</div>

<section class="mt-10">
 <h2 class="mb-1 text-lg font-bold">{{ __('الإضافات') }}</h2>
 <p class="mb-4 text-sm text-brown">{{ __('تظهر داخل نافذة الكيك (شموع، تزيين…). «يطلب كتابة» يفتح للعميل خانة يكتب فيها الكلام، بحد ٢٥ حرف.') }}</p>
 <div class="card overflow-x-auto p-0">
  <table class="table">
   <thead class="max-md:hidden"><tr><th>{{ __('الاسم بالعربي') }}</th><th>{{ __('بالإنجليزي') }}</th><th>{{ __('السعر') }}</th><th>{{ __('يطلب كتابة') }}</th><th>{{ __('ظاهر') }}</th><th></th></tr></thead>
   <tbody>
   @foreach ($extras as $extra)
    <tr>
     <td colspan="6" class="p-0">
      <form method="POST" action="{{ route('admin.extras.update', $extra) }}" class="grid grid-cols-2 md:grid-cols-[1fr_1fr_110px_90px_70px_auto] items-center gap-3 px-4 py-2">
       @csrf @method('PUT')
       <input name="name_ar" value="{{ $extra->name_ar }}" class="input" aria-label="{{ __('الاسم بالعربي') }}">
       <input name="name_en" value="{{ $extra->name_en }}" class="input" dir="ltr" aria-label="{{ __('الاسم بالإنجليزي') }}">
       <input name="price" type="number" min="0" value="{{ $extra->price }}" class="input" aria-label="{{ __('السعر') }}">
       <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="asks_text" value="1" @checked($extra->asks_text) class="size-5 accent-[#5a2e22]"><span class="md:hidden">{{ __('يطلب كتابة') }}</span></label>
       <input type="checkbox" name="is_active" value="1" @checked($extra->is_active) class="size-5 accent-[#5a2e22]" aria-label="{{ __('ظاهر') }}">
       <div class="flex gap-2"><button class="btn-ghost py-1">{{ __('حفظ') }}</button><button form="del-extra-{{ $extra->id }}" class="btn-danger py-1" aria-label="{{ __('حذف') }}">@include('admin._icon', ['name' => 'trash', 'class' => 'size-4'])</button></div>
      </form>
      <form id="del-extra-{{ $extra->id }}" method="POST" action="{{ route('admin.extras.destroy', $extra) }}" data-confirm="{{ __('تحذفين الإضافة؟') }}">@csrf @method('DELETE')</form>
     </td>
    </tr>
   @endforeach
    <tr class="bg-cream/50">
     <td colspan="6" class="p-0">
      <form method="POST" action="{{ route('admin.extras.store') }}" class="grid grid-cols-2 md:grid-cols-[1fr_1fr_110px_90px_70px_auto] items-center gap-3 px-4 py-3">
       @csrf
       <input name="name_ar" placeholder="{{ __('إضافة جديدة') }}" class="input" required>
       <input name="name_en" placeholder="New extra" class="input" dir="ltr" required>
       <input name="price" type="number" min="0" placeholder="{{ __('السعر') }}" class="input" required>
       <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="asks_text" value="1" class="size-5 accent-[#5a2e22]"><span class="md:hidden">{{ __('يطلب كتابة') }}</span></label>
       <input type="checkbox" name="is_active" value="1" checked class="size-5 accent-[#5a2e22]" aria-label="{{ __('ظاهر') }}">
       <button class="btn-primary py-1.5">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('إضافة') }}</button>
      </form>
     </td>
    </tr>
   </tbody>
  </table>
 </div>
</section>
@endsection
