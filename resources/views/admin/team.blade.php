@extends('admin.layout', ['title' => __('الفريق والصلاحيات')])

@section('content')
@php $sections = \App\Models\User::SECTIONS; @endphp
<div class="grid gap-6 xl:grid-cols-3">
 <div class="space-y-4 xl:col-span-2">
  @foreach ($members as $member)
   <section class="card">
    <div class="flex flex-wrap items-center gap-3">
     <span class="grid size-11 place-items-center rounded-full bg-orange/40 font-bold">{{ mb_substr($member->name, 0, 1) }}</span>
     <div class="min-w-0 flex-1"><p class="font-bold">{{ $member->name }} @if ($member->is(auth()->user()))<span class="text-xs font-normal text-brown">{{ __('(أنتِ)') }}</span>@endif</p><p class="text-sm text-brown" dir="ltr" style="text-align:start">{{ $member->email }}</p></div>
     @if ($member->isOwner())
      <span class="badge bg-deep text-paper">{{ __('صاحبة المتجر · كل الصلاحيات') }}</span>
     @else
      <span class="badge bg-cream text-brown">{{ __('موظف') }}</span>
     @endif
    </div>
    @unless ($member->isOwner())
     <form method="POST" action="{{ route('admin.team.update', $member) }}" class="mt-4 border-t border-sand/70 pt-4">
      @csrf @method('PUT')
      <p class="label">{{ __('يقدر يدخل على:') }}</p>
      <div class="grid gap-2 sm:grid-cols-2">
       @foreach ($sections as $key => $label)
        <label class="flex items-center gap-2 rounded-lg border border-sand px-3 py-2 text-sm has-[:checked]:border-deep has-[:checked]:bg-peach/30">
         <input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, $member->permissions ?? [], true)) class="accent-[#5a2e22]"> {{ __($label) }}
        </label>
       @endforeach
      </div>
      <div class="mt-3 flex gap-2"><button class="btn-primary">{{ __('حفظ الصلاحيات') }}</button><button form="rm-{{ $member->id }}" class="btn-danger">{{ __('إزالة من الفريق') }}</button></div>
     </form>
     <form id="rm-{{ $member->id }}" method="POST" action="{{ route('admin.team.destroy', $member) }}" data-confirm="{{ __('تشيلين :name من الفريق؟ حسابه يبقى كعميل عادي.', ['name' => $member->name]) }}" data-confirm-ok="{{ __('نعم، إزالة') }}">@csrf @method('DELETE')</form>
    @endunless
   </section>
  @endforeach
 </div>

 <form method="POST" action="{{ route('admin.team.store') }}" class="card h-fit space-y-4 xl:sticky xl:top-24">
  @csrf
  <h2 class="card-title">{{ __('إضافة موظف') }}</h2>
  <p class="-mt-2 text-sm text-brown">{{ __('يوصله إيميل فيه رابط يختار منه كلمة المرور. لو عنده حساب عميل بنفس الإيميل، ينضاف للفريق بنفس الحساب.') }}</p>
  <label class="block"><span class="label">{{ __('الاسم') }}</span><input name="name" value="{{ old('name') }}" class="input" required></label>
  <label class="block"><span class="label">{{ __('الإيميل') }}</span><input name="email" type="email" value="{{ old('email') }}" class="input" dir="ltr" required></label>
  <div>
   <p class="label">{{ __('الصلاحيات') }}</p>
   <div class="space-y-2">
    @foreach ($sections as $key => $label)
     <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="permissions[]" value="{{ $key }}" @checked(in_array($key, old('permissions', ['orders']), true)) class="accent-[#5a2e22]"> {{ __($label) }}</label>
    @endforeach
   </div>
   <p class="hint">{{ __('إدارة الفريق نفسها خاصة بصاحبة المتجر.') }}</p>
  </div>
  <button class="btn-accent w-full">{{ __('إرسال الدعوة') }}</button>
 </form>
</div>
@endsection
