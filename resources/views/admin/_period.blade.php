<form method="GET" class="flex flex-wrap items-center gap-2">
 <select name="period" data-period class="input w-auto py-1.5 font-semibold" aria-label="{{ __('الفترة') }}">
  @foreach (\App\Support\Period::OPTIONS as $key => $label)
   <option value="{{ $key }}" @selected($period->key === $key)>{{ __($label) }}</option>
  @endforeach
 </select>
 <input type="date" name="from" value="{{ $period->start->toDateString() }}" data-custom class="input hidden w-auto py-1.5" aria-label="{{ __('من') }}">
 <input type="date" name="to" value="{{ $period->end->toDateString() }}" data-custom class="input hidden w-auto py-1.5" aria-label="{{ __('إلى') }}">
 <button data-custom class="btn-primary hidden py-1.5">{{ __('عرض') }}</button>
</form>
