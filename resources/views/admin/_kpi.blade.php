<div class="card relative overflow-hidden">
 <div class="flex items-start justify-between gap-2">
  <p class="text-sm font-semibold text-brown">{{ $label }}</p>
  <span class="grid size-9 place-items-center rounded-xl {{ $tone ?? 'bg-peach/60 text-deep' }}">@include('admin._icon', ['name' => $icon, 'class' => 'size-[18px]'])</span>
 </div>
 <p class="mt-2 font-mono text-3xl font-bold tracking-tight" dir="ltr">{{ number_format($kpi['value']) }}@if ($money ?? false)<span class="ms-1 font-sans text-sm font-semibold text-brown">{{ __('ر.س') }}</span>@endif</p>
 <p class="mt-1 text-xs">
  @if ($kpi['change'] === null)
   <span class="text-brown/60">{{ __('ما في بيانات للفترة السابقة') }}</span>
  @else
   <span @class(['badge', 'bg-green-100 text-green-800' => $kpi['change'] >= 0, 'bg-red-100 text-red-700' => $kpi['change'] < 0]) dir="ltr">{{ $kpi['change'] >= 0 ? '▲' : '▼' }} {{ abs($kpi['change']) }}%</span>
   <span class="text-brown/70">{{ __('عن الفترة السابقة') }}</span>
  @endif
 </p>
</div>
