<label class="flex cursor-pointer items-center gap-3 {{ $class ?? '' }}">
 <input type="checkbox" name="{{ $name }}" value="1" @checked($checked) class="peer sr-only">
 <span class="relative h-6 w-11 rounded-full bg-sand transition after:absolute after:top-0.5 after:start-0.5 after:size-5 after:rounded-full after:bg-white after:shadow after:transition peer-checked:bg-deep peer-checked:after:translate-x-[-20px] ltr:peer-checked:after:translate-x-[20px] peer-focus-visible:ring-4 peer-focus-visible:ring-orange/30"></span>
 <span class="text-sm font-semibold">{{ $label }}</span>
</label>
