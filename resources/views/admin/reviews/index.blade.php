@extends('admin.layout', ['title' => __('لوح التجارب')])

@section('actions')
 <a href="{{ route('admin.reviews.create') }}" class="btn-accent">@include('admin._icon', ['name' => 'plus', 'class' => 'size-4']) {{ __('إضافة للوح') }}</a>
@endsection

@section('content')
<div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
 @foreach ($reviews as $review)
  <div @class(['rounded-xl border-2 p-4 shadow-sm', 'border-deep/20' => $review->is_visible, 'border-dashed border-stone-300 opacity-60' => ! $review->is_visible]) style="background: {{ $review->type === 'photo' ? '#fff' : $review->color }}">
   @if ($review->type === 'photo' && $review->image)<img src="{{ asset($review->image) }}" alt="" class="mb-2 h-28 w-full rounded object-cover">@endif
   <p class="text-sm">{{ $review->body_ar }}</p>
   @if ($review->source_ar)<p class="mt-1 text-xs text-brown">— {{ $review->source_ar }}</p>@endif
   <div class="mt-3 flex gap-3 text-sm">
    <a href="{{ route('admin.reviews.edit', $review) }}" class="font-semibold underline">{{ __('تعديل') }}</a>
    <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="{{ __('تحذفين هذي التجربة من اللوح؟') }}">@csrf @method('DELETE')<button class="text-red-700 underline">{{ __('حذف') }}</button></form>
   </div>
  </div>
 @endforeach
</div>
@endsection
