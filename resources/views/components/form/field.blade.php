@props(['name', 'label', 'hint' => null, 'required' => false, 'minlength' => null, 'type' => 'text', 'value' => null, 'placeholder' => null, 'voice' => false])
<div class="space-y-1.5">
  <label for="{{ $name }}" class="block font-label text-label-md text-on-surface">{{ $label }}@if($required)<span class="text-error"> *</span>@endif</label>
  @if ($type === 'textarea')
    @if($voice)<div class="relative">@endif
    <textarea id="{{ $name }}" name="{{ $name }}" rows="{{ $attributes->get('rows', 4) }}" placeholder="{{ $placeholder }}" @required($required) @if($minlength) minlength="{{ $minlength }}" @endif
      class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 @if($voice) pb-12 pr-12 @endif">{{ old($name, $value) }}</textarea>
    @if($voice)
      <button type="button" data-voice="{{ $name }}" aria-label="{{ __t('বাংলায় ভয়েস টাইপিং') }}" title="{{ __t('বাংলায় ভয়েস টাইপিং') }}" aria-pressed="false"
        class="absolute bottom-2 right-2 inline-flex h-9 w-9 items-center justify-center rounded-full text-primary transition-colors hover:bg-primary-fixed/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mic</span>
      </button>
      <span data-voice-status="{{ $name }}" class="sr-only" role="status" aria-live="polite"></span>
    </div>
    @endif
  @elseif ($type === 'select')
    <select id="{{ $name }}" name="{{ $name }}" @required($required) class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface focus:border-primary focus:ring-2 focus:ring-primary/20">
      {{ $slot }}
    </select>
  @else
    @if($voice)<div class="relative">@endif
    <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}" placeholder="{{ $placeholder }}" @required($required) @if($minlength) minlength="{{ $minlength }}" @endif
      class="w-full rounded-xl border @error($name) border-error @else border-outline-variant @enderror bg-surface px-4 py-2.5 font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:border-primary focus:ring-2 focus:ring-primary/20 @if($voice) pr-12 @endif">
    @if($voice)
      <button type="button" data-voice="{{ $name }}" aria-label="{{ __t('বাংলায় ভয়েস টাইপিং') }}" title="{{ __t('বাংলায় ভয়েস টাইপিং') }}" aria-pressed="false"
        class="absolute bottom-1.5 right-2 inline-flex h-9 w-9 items-center justify-center rounded-full text-primary transition-colors hover:bg-primary-fixed/60 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">mic</span>
      </button>
      <span data-voice-status="{{ $name }}" class="sr-only" role="status" aria-live="polite"></span>
    </div>
    @endif
  @endif
  @if ($hint)<p class="font-body text-body-sm text-on-surface-variant">{{ $hint }}</p>@endif
  @error($name)<p class="font-body text-body-sm text-error flex items-center gap-1.5" role="alert"><span class="material-symbols-outlined text-[16px]">error</span>{{ $message }}</p>@enderror
</div>
