@php
 $labels = [
  'pending' => ['بانتظار التأكيد', 'bg-amber-100 text-amber-900'],
  'on_hold' => ['موقوف: الإيصال', 'bg-red-100 text-red-800'],
  'confirmed' => ['مؤكد', 'bg-sky-100 text-sky-900'],
  'baking' => ['في الفرن', 'bg-orange/30 text-deep'],
  'out_for_delivery' => ['مع المندوب', 'bg-violet-100 text-violet-900'],
  'delivered' => ['تم التوصيل', 'bg-mint/50 text-green-900'],
  'cancelled' => ['ملغي', 'bg-stone-200 text-stone-600'],
  'new' => ['جديد', 'bg-amber-100 text-amber-900'],
  'contacted' => ['تم التواصل', 'bg-sky-100 text-sky-900'],
  'declined' => ['مرفوض', 'bg-stone-200 text-stone-600'],
 ];
 [$label, $class] = $labels[$status] ?? [$status, 'bg-stone-100'];
@endphp
<span class="badge whitespace-nowrap {{ $class }}">{{ $label }}</span>
