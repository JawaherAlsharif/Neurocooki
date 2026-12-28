{{-- labelled input, $model is the record being edited --}}
@php
 $value = old($name, $model->{$name} instanceof \Carbon\CarbonInterface ? $model->{$name}->format('Y-m-d') : $model->{$name});
 $type ??= 'text';
@endphp
<label class="block {{ $class ?? '' }}">
 <span class="label">{{ $label }}</span>
 @if ($type === 'textarea')
  <textarea name="{{ $name }}" rows="{{ $rows ?? 3 }}" @isset($dir) dir="{{ $dir }}" @endisset @isset($placeholder) placeholder="{{ $placeholder }}" @endisset class="input">{{ $value }}</textarea>
 @else
  <input name="{{ $name }}" type="{{ $type }}" value="{{ $value }}" @isset($dir) dir="{{ $dir }}" @endisset @isset($placeholder) placeholder="{{ $placeholder }}" @endisset {{ $attrs ?? '' }} @class(['input', 'h-10 p-1' => $type === 'color'])>
 @endif
 @isset($hint)<span class="hint">{{ $hint }}</span>@endisset
</label>
