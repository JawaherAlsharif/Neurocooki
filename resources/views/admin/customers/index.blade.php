@extends('admin.layout', ['title' => __('العملاء')])

@section('crumb', trans_choice(':n عميل', $customers->total(), ['n' => $customers->total()]))

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
 <form method="GET" class="flex w-full gap-2 sm:w-auto">
  <input name="q" value="{{ $search }}" placeholder="{{ __('اسم، إيميل أو جوال') }}" class="input min-w-0 flex-1 py-1.5 sm:w-64 sm:flex-none">
  <button class="btn-ghost py-1.5">{{ __('بحث') }}</button>
 </form>
</div>

<div class="mt-6 overflow-x-auto card p-0">
 <table class="table-cards w-full text-sm">
  <thead class="bg-sand/50"><tr>
   <th class="p-3 text-start">{{ __('الاسم') }}</th><th class="p-3 text-start">{{ __('الإيميل') }}</th><th class="p-3 text-start">{{ __('الجوال') }}</th>
   <th class="p-3 text-start">{{ __('الطلبات') }}</th><th class="p-3 text-start">{{ __('مجموع المشتريات') }}</th><th class="p-3 text-start">{{ __('التسجيل') }}</th>
  </tr></thead>
  <tbody>
  @forelse ($customers as $customer)
   <tr class="border-t border-deep/10">
    <td class="card-head p-3 font-semibold">{{ $customer->name }} @unless ($customer->hasVerifiedEmail())<span class="ms-1 rounded-full bg-amber-100 px-2 py-0.5 text-xs text-amber-900">{{ __('غير مفعّل') }}</span>@endunless</td>
    <td data-label="{{ __('الإيميل') }}" class="p-3"><span dir="ltr">{{ $customer->email }}</span></td>
    <td data-label="{{ __('الجوال') }}" class="p-3"><span dir="ltr">@if ($customer->phone)<a class="underline" href="https://wa.me/966{{ substr($customer->phone, 1) }}" target="_blank" rel="noopener">{{ $customer->phone }}</a>@endif</span></td>
    <td data-label="{{ __('الطلبات') }}" class="p-3">{{ $customer->orders_count }}</td>
    <td data-label="{{ __('مجموع المشتريات') }}" class="p-3 font-bold">{{ (int) $customer->orders_sum_total }} {{ __('ر.س') }}</td>
    <td data-label="{{ __('التسجيل') }}" class="p-3">{{ $customer->created_at->format('Y/m/d') }}</td>
   </tr>
  @empty
   <tr><td colspan="6" class="p-8 text-center text-brown">{{ __('ما في عملاء.') }}</td></tr>
  @endforelse
  </tbody>
 </table>
</div>
<div class="mt-4">{{ $customers->links('admin._pager') }}</div>
@endsection
