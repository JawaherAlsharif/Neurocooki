@if ($paginator->hasPages())
<nav class="acPager" aria-label="{{ __('الصفحات') }}">
 @if ($paginator->onFirstPage())<span>{{ __('السابق') }}</span>@else<a href="{{ $paginator->previousPageUrl() }}">{{ __('السابق') }}</a>@endif
 <b>{{ $paginator->currentPage() }} / {{ $paginator->lastPage() }}</b>
 @if ($paginator->hasMorePages())<a href="{{ $paginator->nextPageUrl() }}">{{ __('التالي') }}</a>@else<span>{{ __('التالي') }}</span>@endif
</nav>
@endif
