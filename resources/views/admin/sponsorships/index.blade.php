@extends('admin.layout', ['title' => __('طلبات الرعاية')])

@section('actions')
 <a href="{{ route('admin.packages.index') }}" class="btn-ghost">@include('admin._icon', ['name' => 'packages', 'class' => 'size-4']) {{ __('الباقات') }}</a>
@endsection

@section('content')
<div class="space-y-4">
 @forelse ($requests as $req)
  <div class="grid gap-4 card md:grid-cols-4">
   <div class="md:col-span-2">
    <div class="flex items-center gap-2"><span class="font-bold">{{ $req->organization }}</span> @include('admin._status', ['status' => $req->status])</div>
    <div class="mt-1 text-sm">{{ $req->contact_name }} · <a class="underline" dir="ltr" href="https://wa.me/966{{ substr($req->phone, 1) }}" target="_blank" rel="noopener">{{ $req->phone }}</a></div>
    @if ($req->notes)<p class="mt-2 text-sm text-brown">{{ $req->notes }}</p>@endif
   </div>
   <div class="text-sm">
    <div>{{ $req->event_date->format('Y/m/d') }}</div>
    <div>{{ $req->days }} × {{ $req->per_day }} = <b>{{ $req->total() }}</b> {{ __('حبة') }}</div>
    <div class="font-semibold">{{ __($req->package) }}</div>
   </div>
   <form method="POST" action="{{ route('admin.sponsorships.update', $req) }}" class="flex items-start gap-2">
    @csrf @method('PATCH')
    <select name="status" class="input w-auto py-1.5">
     @foreach (['new' => __('جديد'), 'contacted' => __('تم التواصل'), 'confirmed' => __('مؤكد'), 'declined' => __('مرفوض')] as $value => $text)
      <option value="{{ $value }}" @selected($req->status === $value)>{{ $text }}</option>
     @endforeach
    </select>
    <button class="btn-ghost py-1">{{ __('حفظ') }}</button>
   </form>
  </div>
 @empty
  <p class="rounded-2xl border-2 border-dashed border-brown/30 p-8 text-center text-brown">{{ __('ما في طلبات رعاية لسا.') }}</p>
 @endforelse
</div>
<div class="mt-4">{{ $requests->links('admin._pager') }}</div>
@endsection
