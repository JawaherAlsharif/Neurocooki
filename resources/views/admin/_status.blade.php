@php
 $labels = [
  'pending' => [__('بانتظار التأكيد'), 'bg-amber-100 text-amber-900'],
  'on_hold' => [__('موقوف: الإيصال'), 'bg-red-100 text-red-800'],
  'confirmed' => [__('مؤكد'), 'bg-sky-100 text-sky-900'],
  'baking' => [__('في الفرن'), 'bg-orange/30 text-deep'],
  'out_for_delivery' => [__('مع المندوب'), 'bg-violet-100 text-violet-900'],
  'delivered' => [__('تم التوصيل'), 'bg-mint/50 text-green-900'],
  'cancelled' => [__('ملغي'), 'bg-stone-200 text-stone-600'],
  'new' => [__('جديد'), 'bg-amber-100 text-amber-900'],
  'contacted' => [__('تم التواصل'), 'bg-sky-100 text-sky-900'],
  'declined' => [__('مرفوض'), 'bg-stone-200 text-stone-600'],
 ];
 [$label, $class] = $labels[$status] ?? [$status, 'bg-stone-100'];
@endphp
<span class="badge whitespace-nowrap {{ $class }}">{{ $label }}</span>
