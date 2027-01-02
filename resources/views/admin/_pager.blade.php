@if ($paginator->hasPages())
<nav class="flex flex-wrap items-center justify-between gap-3 text-sm" aria-label="{{ __('الصفحات') }}">
 <p class="text-brown">{{ __('عرض') }} {{ $paginator->firstItem() }}–{{ $paginator->lastItem() }} {{ __('من') }} {{ $paginator->total() }}</p>
 <div class="flex items-center gap-1">
  @if ($paginator->onFirstPage())
   <span class="btn-ghost cursor-default opacity-40"><span class="flip">→</span> {{ __('السابق') }}</span>
  @else
   <a href="{{ $paginator->previousPageUrl() }}" class="btn-ghost" rel="prev"><span class="flip">→</span> {{ __('السابق') }}</a>
  @endif
  @foreach ($elements as $element)
   @if (is_string($element))
    <span class="px-2 text-brown/60 max-sm:hidden">…</span>
   @elseif (is_array($element))
    @foreach ($element as $page => $url)
     @if ($page == $paginator->currentPage())
      <span class="grid size-9 place-items-center rounded-xl bg-deep max-sm:hidden font-bold text-paper" aria-current="page">{{ $page }}</span>
     @else
      <a href="{{ $url }}" class="max-sm:hidden grid size-9 place-items-center rounded-xl font-semibold hover:bg-paper">{{ $page }}</a>
     @endif
    @endforeach
   @endif
  @endforeach
  {{-- phones: just "page 2 of 9" instead of every number --}}
  <span class="px-2 font-semibold sm:hidden">{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</span>
  @if ($paginator->hasMorePages())
   <a href="{{ $paginator->nextPageUrl() }}" class="btn-ghost" rel="next">{{ __('التالي') }} <span class="flip">←</span></a>
  @else
   <span class="btn-ghost cursor-default opacity-40">{{ __('التالي') }} <span class="flip">←</span></span>
  @endif
 </div>
</nav>
@endif
