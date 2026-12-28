<label class="block {{ $class ?? '' }}">
 <span class="label">{{ $label }}</span>
 @if (($type ?? 'text') === 'textarea')
  <textarea name="{{ $name }}" rows="{{ $rows ?? 3 }}" @isset($dir) dir="{{ $dir }}" @endisset class="input">{{ $value }}</textarea>
 @else
  <input name="{{ $name }}" type="{{ $type ?? 'text' }}" value="{{ $value }}" @isset($dir) dir="{{ $dir }}" @endisset @isset($placeholder) placeholder="{{ $placeholder }}" @endisset {!! $attrs ?? '' !!} class="input">
 @endif
 @isset($hint)<span class="hint">{{ $hint }}</span>@endisset
</label>
