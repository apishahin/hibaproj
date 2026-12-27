@props(['name', 'label', 'hint' => null, 'required' => false, 'minlength' => null, 'maxlength' => null, 'min' => null, 'max' => null, 'step' => null, 'type' => 'text', 'value' => null, 'placeholder' => null])
<div class="space-y-1.5">
  <label for="{{ $name }}" class="block font-label text-label-md text-on-surface">{{ $label }}@if($required)<span class="text-error"> *</span>@endif</label>
  @if ($type === 'textarea')
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $attributes->get('rows', 4) }}" placeholder="{{ $placeholder }}" @required($required) @if($minlength) minlength="{{ $minlength }}" @endif @if($maxlength) maxlength="{{ $maxlength }}" @endif
      class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">{{ old($name, $value) }}</textarea>
  @elseif ($type === 'select')
    <select id="{{ $name }}" name="{{ $name }}" @required($required) class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
      {{ $slot }}
    </select>
  @else
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @required($required) @if($minlength) minlength="{{ $minlength }}" @endif @if($maxlength) maxlength="{{ $maxlength }}" @endif @if($min !== null) min="{{ $min }}" @endif @if($max !== null) max="{{ $max }}" @endif @if($step !== null) step="{{ $step }}" @endif
      class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20">
  @endif
  @if ($hint)<p class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</p>@endif
  @error($name)<p class="font-body text-body-sm text-error flex items-center gap-1.5" role="alert"><span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}</p>@enderror
</div>
