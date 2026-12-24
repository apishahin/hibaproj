@php($listingAnswers = isset($listing) ? ($listing->custom_fields ?? []) : [])
@foreach($customFields as $field)
  @php($answer = old('custom_fields.'.$field['key'], $listingAnswers[$field['key']] ?? ''))
  @if($field['enabled'])
    <div data-gift-order="{{ $field['order'] }}" class="col-span-full space-y-1">
      <label class="block font-label text-label-md text-on-surface">{{ $field['label'] }} @if($field['required'])<span class="text-error">*</span>@endif</label>
      @switch($field['type'])
        @case('textarea')<textarea name="custom_fields[{{ $field['key'] }}]" rows="3" placeholder="{{ $field['placeholder'] }}" @required($field['required']) class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3">{{ $answer }}</textarea>@break
        @case('select')<select name="custom_fields[{{ $field['key'] }}]" @required($field['required']) class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3"><option value="">{{ $field['placeholder'] ?: __t('নির্বাচন করুন') }}</option>@foreach($field['options'] as $option)<option value="{{ $option }}" @selected($answer===$option)>{{ $option }}</option>@endforeach</select>@break
        @case('checkbox')<label class="inline-flex gap-2 items-center"><input type="checkbox" name="custom_fields[{{ $field['key'] }}]" value="1" @checked((bool)$answer) @required($field['required'])>{{ $field['label'] }}</label>@break
        @case('number')<input type="number" name="custom_fields[{{ $field['key'] }}]" value="{{ $answer }}" placeholder="{{ $field['placeholder'] }}" @required($field['required']) class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3">@break
        @case('date')<input type="date" name="custom_fields[{{ $field['key'] }}]" value="{{ $answer }}" @required($field['required']) class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3">@break
        @default<input type="text" name="custom_fields[{{ $field['key'] }}]" value="{{ $answer }}" placeholder="{{ $field['placeholder'] }}" maxlength="255" @required($field['required']) class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-3">
      @endswitch
      @if($field['hint'])<p class="text-xs text-on-surface-variant">{{ $field['hint'] }}</p>@endif
      @error('custom_fields.'.$field['key'])<p class="text-error text-sm">{{ $message }}</p>@enderror
    </div>
  @endif
@endforeach
