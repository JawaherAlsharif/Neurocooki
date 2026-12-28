<div class="acFields">
 <label class="fld"><span>{{ __('اسم العنوان') }}</span><input name="label" value="{{ $a->label }}" placeholder="{{ __('البيت، الدوام…') }}" maxlength="40" required></label>
 <label class="fld"><span>{{ __('الحي (داخل جدة)') }}</span><input name="district" value="{{ $a->district }}" maxlength="80" required></label>
</div>
<label class="fld"><span>{{ __('العنوان أو رابط الموقع') }}</span><input name="address" value="{{ $a->address }}" maxlength="255" required></label>
<label class="acCheck" style="margin-top:12px"><input type="checkbox" name="is_default" value="1" @checked($a->is_default)> {{ __('اجعله العنوان الافتراضي') }}</label>
