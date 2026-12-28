@extends('layouts.account', ['title' => __('عناويني')])

@section('nav', true)

@section('content')
<div class="acHead"><div><span class="en">ADDRESSES</span><h1>{{ __('عناويني') }}</h1></div></div>
@include('auth._errors')

<div class="acAddrs">
 @foreach ($addresses as $address)
  <details class="acAddr card" @if ($errors->any() && old('id') == $address->id) open @endif>
   <summary>
    <div><b>{{ $address->label }}</b> @if ($address->is_default)<span class="acBadge is-delivered">{{ __('الافتراضي') }}</span>@endif
     <p>{{ $address->district }} · {{ $address->address }}</p></div>
    <span class="acEdit">{{ __('تعديل') }}</span>
   </summary>
   <form method="POST" action="{{ route('account.addresses.update', $address) }}">
    @csrf @method('PUT')
    <input type="hidden" name="id" value="{{ $address->id }}">
    @include('account._address', ['a' => $address])
    <div class="acRow">
     <button class="btn" type="submit">{{ __('احفظ') }}</button>
    </div>
   </form>
   <form method="POST" action="{{ route('account.addresses.destroy', $address) }}" onsubmit="return confirm('{{ __('تحذف هذا العنوان؟') }}')">
    @csrf @method('DELETE')<button class="acLink acDanger" type="submit">{{ __('حذف العنوان') }}</button>
   </form>
  </details>
 @endforeach
</div>

<section class="card">
 <h3>{{ __('عنوان جديد') }}</h3>
 <form method="POST" action="{{ route('account.addresses.store') }}">
  @csrf
  @include('account._address', ['a' => new \App\Models\Address])
  <button class="btn" type="submit" style="margin-top:14px">{{ __('أضف العنوان') }}</button>
 </form>
</section>
@endsection
