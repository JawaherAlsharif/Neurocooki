@extends('admin.layout', ['title' => 'التقارير'])

@section('crumb', $period->label().' · '.$period->start->format('Y/m/d').' – '.$period->end->format('Y/m/d'))

@section('actions')
 @include('admin._period')
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
 @include('admin._kpi', ['label' => 'المبيعات', 'kpi' => $kpis['revenue'], 'icon' => 'reports', 'money' => true, 'tone' => 'bg-orange text-choc'])
 @include('admin._kpi', ['label' => 'الطلبات', 'kpi' => $kpis['orders'], 'icon' => 'orders'])
 @include('admin._kpi', ['label' => 'متوسط الطلب', 'kpi' => $kpis['average'], 'icon' => 'packages', 'money' => true])
 @include('admin._kpi', ['label' => 'حبات مباعة', 'kpi' => $kpis['items'], 'icon' => 'menu'])
</div>

<div class="mt-6 flex flex-wrap items-center gap-2">
 <span class="text-sm font-semibold text-brown">تصدير Excel (CSV):</span>
 <a class="btn-ghost" href="{{ route('admin.reports.export', ['type' => 'orders'] + $period->query()) }}">@include('admin._icon', ['name' => 'download', 'class' => 'size-4']) الطلبات</a>
 <a class="btn-ghost" href="{{ route('admin.reports.export', ['type' => 'products'] + $period->query()) }}">@include('admin._icon', ['name' => 'download', 'class' => 'size-4']) مبيعات المنتجات</a>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-2">
 <section class="card p-0">
  <h2 class="card-title px-5 pt-5">المبيعات اليومية</h2>
  <div class="max-h-[420px] overflow-auto">
   <table class="table">
    <thead class="sticky top-0 bg-paper"><tr><th>اليوم</th><th>الطلبات</th><th>المبيعات</th><th>المتوسط</th></tr></thead>
    <tbody>
    @forelse ($days as $d)
     <tr><td>{{ \Carbon\Carbon::parse($d['day'])->locale('ar')->translatedFormat('l') }} <span class="font-mono text-brown">{{ \Carbon\Carbon::parse($d['day'])->format('Y/m/d') }}</span></td><td>{{ $d['orders'] }}</td><td class="font-bold">{{ number_format($d['revenue']) }} ر.س</td><td>{{ number_format($d['revenue'] / max(1, $d['orders'])) }} ر.س</td></tr>
    @empty
     <tr><td colspan="4" class="py-10 text-center text-brown/70">ما في مبيعات</td></tr>
    @endforelse
    </tbody>
    @if ($days->isNotEmpty())
     <tfoot><tr class="bg-sand/30 font-bold"><td class="px-4 py-3">المجموع</td><td class="px-4">{{ $days->sum('orders') }}</td><td class="px-4">{{ number_format($days->sum('revenue')) }} ر.س</td><td></td></tr></tfoot>
    @endif
   </table>
  </div>
 </section>

 <section class="card p-0">
  <h2 class="card-title px-5 pt-5">مبيعات المنتجات</h2>
  <div class="max-h-[420px] overflow-auto">
   <table class="table">
    <thead class="sticky top-0 bg-paper"><tr><th>المنتج</th><th>الكمية</th><th>المبيعات</th><th>النسبة</th></tr></thead>
    <tbody>
    @php $all = max(1, $products->sum('revenue')); @endphp
    @forelse ($products as $p)
     <tr><td class="font-semibold">{{ $p->name }}</td><td>{{ $p->qty }}</td><td class="font-bold">{{ number_format($p->revenue) }} ر.س</td>
      <td><div class="flex items-center gap-2"><div class="h-1.5 w-16 rounded-full bg-sand"><div class="h-1.5 rounded-full bg-orange" style="width: {{ round($p->revenue / $all * 100) }}%"></div></div><span class="text-xs">{{ round($p->revenue / $all * 100) }}%</span></div></td></tr>
    @empty
     <tr><td colspan="4" class="py-10 text-center text-brown/70">ما في مبيعات</td></tr>
    @endforelse
    </tbody>
   </table>
  </div>
 </section>

 <section class="card p-0">
  <h2 class="card-title px-5 pt-5">الأحياء</h2>
  <table class="table">
   <thead><tr><th>الحي</th><th>الطلبات</th><th>المبيعات</th></tr></thead>
   <tbody>
   @forelse ($districts as $d)
    <tr><td class="font-semibold">{{ $d->district }}</td><td>{{ $d->orders }}</td><td>{{ number_format($d->revenue) }} ر.س</td></tr>
   @empty
    <tr><td colspan="3" class="py-10 text-center text-brown/70">لا يوجد</td></tr>
   @endforelse
   </tbody>
  </table>
 </section>

 <section class="card p-0">
  <h2 class="card-title px-5 pt-5">الطلبات حسب الحالة <span class="text-xs font-normal text-brown">(تشمل الملغية)</span></h2>
  <table class="table">
   <tbody>
   @forelse ($statuses as $status => $count)
    <tr><td>@include('admin._status', ['status' => $status])</td><td class="font-bold">{{ $count }}</td></tr>
   @empty
    <tr><td class="py-10 text-center text-brown/70">لا يوجد</td></tr>
   @endforelse
   </tbody>
  </table>
 </section>
</div>
@endsection
