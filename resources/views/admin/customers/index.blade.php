@extends('admin.layout', ['title' => 'العملاء'])

@section('crumb', $customers->total().' عميل')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
 <form method="GET" class="flex w-full gap-2 sm:w-auto">
  <input name="q" value="{{ $search }}" placeholder="اسم، إيميل أو جوال" class="input min-w-0 flex-1 py-1.5 sm:w-64 sm:flex-none">
  <button class="btn-ghost py-1.5">بحث</button>
 </form>
</div>

<div class="mt-6 overflow-x-auto card p-0">
 <table class="table-cards w-full text-sm">
  <thead class="bg-sand/50"><tr>
   <th class="p-3 text-start">الاسم</th><th class="p-3 text-start">الإيميل</th><th class="p-3 text-start">الجوال</th>
   <th class="p-3 text-start">الطلبات</th><th class="p-3 text-start">مجموع المشتريات</th><th class="p-3 text-start">التسجيل</th>
  </tr></thead>
  <tbody>
  @forelse ($customers as $customer)
   <tr class="border-t border-deep/10">
    <td class="card-head p-3 font-semibold">{{ $customer->name }} @unless ($customer->hasVerifiedEmail())<span class="ms-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-900">غير مفعّل</span>@endunless</td>
    <td data-label="الإيميل" class="p-3"><span dir="ltr">{{ $customer->email }}</span></td>
    <td data-label="الجوال" class="p-3"><span dir="ltr">@if ($customer->phone)<a class="underline" href="https://wa.me/966{{ substr($customer->phone, 1) }}" target="_blank" rel="noopener">{{ $customer->phone }}</a>@endif</span></td>
    <td data-label="الطلبات" class="p-3">{{ $customer->orders_count }}</td>
    <td data-label="مجموع المشتريات" class="p-3 font-bold">{{ (int) $customer->orders_sum_total }} ر.س</td>
    <td data-label="التسجيل" class="p-3">{{ $customer->created_at->format('Y/m/d') }}</td>
   </tr>
  @empty
   <tr><td colspan="6" class="p-8 text-center text-brown">ما في عملاء.</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
<div class="mt-4">{{ $customers->links('admin._pager') }}</div>
@endsection
