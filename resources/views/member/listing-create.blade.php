@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">lightbulb</span>
      <p class="font-body text-body-sm text-on-primary-fixed">{{ __t('যে জিনিস আপনার ঘরে অব্যবহৃত, সেটি কারো জীবনে নতুন হতে পারে। সঠিক তথ্য দিলে হস্তান্তর দ্রুত হয়।') }}</p>
    </div>

    <div class="flex items-center gap-2 font-label text-label-md">
      <span class="w-7 h-7 rounded-full bg-primary text-on-primary inline-flex items-center justify-center tabular-nums">{{ \App\Support\Locale::number(1) }}</span>
      <span class="text-on-surface">{{ __t('তথ্য দিন') }}</span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant">{{ __t('২ যাচাই') }}</span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant">{{ __t('৩ প্রকাশ') }}</span>
    </div>

    <form method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data" data-gift-builder class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <div data-gift-order="{{ $formFields['title']['order'] }}" class="space-y-1">
        <x-form.field name="title" :label="__t($formFields['title']['label'])" :required="$formRules['title_required']" :minlength="$formRules['title_required'] ? $formRules['title_min'] : null" :maxlength="$formRules['title_max']" :placeholder="__t($formFields['title']['placeholder'])" />
        <p class="text-xs text-on-surface-variant">{{ __t($formFields['title']['hint'] ?: ($formRules['title_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['title_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।')) ) }}</p>
      </div>
      @if($formFields['description']['enabled'])
      <div data-gift-order="{{ $formFields['description']['order'] }}" class="space-y-1">
        <x-form.field name="description" :label="__t($formFields['description']['label'])" type="textarea" :required="$formRules['description_required']" :minlength="$formRules['description_required'] ? $formRules['description_min'] : null" :maxlength="$formRules['description_max']" :rows="5" :placeholder="__t($formFields['description']['placeholder'])" />
        <p class="text-xs text-on-surface-variant">{{ __t($formFields['description']['hint'] ?: ($formRules['description_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['description_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।')) ) }}</p>
      </div>
      @endif
      <fieldset data-gift-order="35" class="space-y-3 rounded-xl border border-outline-variant bg-surface-container-low/40 p-4">
        <legend class="px-1 font-label text-label-md text-on-surface">{{ __t('পরিমাণ') }}</legend>
        <div class="grid gap-3 sm:grid-cols-2">
          <label class="grid gap-1 font-label text-label-sm text-on-surface">{{ __t('কত পরিমাণ আছে') }}
            <input type="number" name="quantity" value="{{ old('quantity', '1') }}" min="0.001" max="999999999.999" step="0.001" required inputmode="decimal" class="min-h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base">
            @error('quantity')<span role="alert" class="text-xs text-error">{{ $message }}</span>@enderror
          </label>
          <label class="grid gap-1 font-label text-label-sm text-on-surface">{{ __t('একক') }}
            <select name="quantity_unit" required class="min-h-11 rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base">
              @foreach($quantityUnits as $unit)<option value="{{ $unit }}" @selected(old('quantity_unit', 'টি') === $unit)>{{ $unit }}</option>@endforeach
            </select>
            @error('quantity_unit')<span role="alert" class="text-xs text-error">{{ $message }}</span>@enderror
          </label>
        </div>
        <label class="flex min-h-11 cursor-pointer items-start gap-3 text-sm text-on-surface">
          <input type="checkbox" name="allow_partial" value="1" @checked(old('allow_partial', false)) class="mt-1 h-4 w-4 accent-primary">
          <span><span class="block font-label">{{ __t('ভাগ করে দেওয়া যাবে') }}</span><span class="block text-xs text-on-surface-variant">{{ __t('চালু করলে অনুরোধকারী অবশিষ্ট পরিমাণের মধ্যে কতটা নেবেন তা বেছে নিতে পারবেন।') }}</span></span>
        </label>
      </fieldset>
      @include('member._gift-custom-fields')

      @if($formFields['photos']['enabled'])
      <div data-gift-order="{{ $formFields['photos']['order'] }}" class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">{{ __t($formFields['photos']['label']) }} @if($photoRequired)<span class="text-error">*</span>@endif ({{ __t('সর্বোচ্চ') }} {{ $photoSettings['max_count'] }} {{ __t('টি, প্রতিটি') }} {{ number_format($photoSettings['max_size_kb'] / 1024, 1) }}MB)</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple @required($photoRequired)
               aria-label="{{ __t('ছবি বাছাই করুন') }}" data-gift-photo-limit data-max-count="{{ $photoUploadLimit }}" data-max-total="{{ $photoSettings['max_count'] }}" data-existing-count="0" data-photos-required="{{ $photoSettings['required'] ? '1' : '0' }}" data-max-size-kb="{{ $photoSettings['max_size_kb'] }}" data-preview="photo-preview" class="sr-only" style="position:absolute;width:1px;height:1px;padding:0;margin:-1px;overflow:hidden;clip:rect(0,0,0,0);white-space:nowrap;border:0;">
        <div data-photo-dropzone="photos" role="button" tabindex="0" aria-label="{{ __t('ছবি টেনে এনে এখানে ছাড়ুন অথবা ফাইল বাছাই করুন') }}"
             class="flex min-h-20 cursor-pointer flex-col items-center justify-center gap-1 rounded-xl border-2 border-dashed border-outline-variant bg-surface-container-low/50 px-4 py-4 text-center text-on-surface-variant transition-colors hover:border-primary hover:bg-primary-fixed/20">
          <span class="material-symbols-outlined text-primary">cloud_upload</span>
          <span class="font-label text-label-md">{{ __t('ছবি এখানে টেনে এনে ছাড়ুন, অথবা বাছাই করতে চাপ দিন') }}</span>
        </div>
        <input id="photo-camera" type="file" accept="image/jpeg,image/png,image/webp" capture="environment" class="hidden" data-photo-camera-for="photos">
        <div class="flex flex-col items-start gap-2 sm:flex-row sm:items-center sm:gap-x-3">
          <button type="button" data-open-photo-camera class="shrink-0 inline-flex min-h-8 w-fit items-center justify-center gap-1 rounded-lg border border-outline-variant bg-white px-3 py-1 font-label text-xs text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">photo_camera</span> {{ __t('ক্যামেরা দিয়ে ছবি তুলুন') }}
          </button>
          <p data-photo-capacity-note data-number-locale="{{ app()->getLocale() }}" class="w-full text-left font-body text-[12px] text-on-surface-variant sm:w-auto sm:basis-48 sm:min-w-0 sm:flex-1">{{ __t('সর্বোচ্চ') }} {{ \App\Support\Locale::number($photoSettings['max_count']) }} {{ __t('টি ছবি (পরিষ্কার আলোয় তোলা ছবি দেওয়ার অনুরোধ করা হলো)') }}</p>
        </div>
        <p data-photo-compression-status class="hidden font-body text-[11px] text-primary" aria-live="polite"></p>

        {{-- v17 — ছবি বেছে নিলেই প্রিভিউ --}}
        <div id="photo-preview" class="grid grid-cols-4 gap-2" hidden></div>
        @error('photos.*')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
      </div>
      @endif

      <div data-gift-order="{{ $formFields['category']['order'] }}">
        <x-form.field name="category_id" :label="__t($formFields['category']['label'])" type="select" required>
          <option value="">{{ __t($formFields['category']['placeholder']) }}</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ place($c) }}</option>@endforeach
        </x-form.field>
        @if($formFields['category']['hint'])<p class="mt-1 text-xs text-on-surface-variant">{{ __t($formFields['category']['hint']) }}</p>@endif
      </div>
      <div data-gift-order="{{ $formFields['condition']['order'] }}">
        <x-form.field name="condition" :label="__t($formFields['condition']['label'])" type="select" required>
          <option value="">{{ __t($formFields['condition']['placeholder']) }}</option>
          @foreach ($conditionOptions as $k => $option) @if($option['enabled'])<option value="{{ $k }}" @selected(old('condition', $defaultCondition) === $k)>{{ __t($option['label']) }}</option>@endif @endforeach
        </x-form.field>
        @if($formFields['condition']['hint'])<p class="mt-1 text-xs text-on-surface-variant">{{ __t($formFields['condition']['hint']) }}</p>@endif
      </div>

      {{-- v16 — দাতা একাধিক হস্তান্তর ধরন টিক করতে পারবে --}}
      <fieldset data-gift-order="{{ $formFields['handover_modes']['order'] }}" class="space-y-1.5">
        <legend class="font-label text-label-md text-on-surface">{{ __t($formFields['handover_modes']['label']) }} <span class="text-error">*</span></legend>
        <p class="font-body text-body-sm text-on-surface-variant -mt-1">{{ __t($formFields['handover_modes']['hint']) }}</p>
        @error('handover_modes')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror

        <div class="grid sm:grid-cols-2 gap-1.5">
          @foreach ($handoverOptions as $k => $opt)
            <label class="flex items-start gap-2 border border-outline-variant rounded-xl px-2.5 py-2 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/60 transition-colors">
              <input type="checkbox" name="handover_modes[]" value="{{ $k }}"
                     @checked(in_array($k, old('handover_modes', \App\Models\Listing::defaultHandoverModes()), true))
                     class="mt-0.5 w-4 h-4 rounded text-primary">
              <span class="space-y-0.5 min-w-0">
                <span class="flex items-center gap-1 font-label text-label-md text-on-surface">
                  <span class="material-symbols-outlined text-[16px] text-primary">{{ $opt['icon'] }}</span>{{ __t($opt['label']) }}
                </span>
                <span class="block font-body text-xs leading-snug text-on-surface-variant">{{ __t($opt['hint']) }}</span>
              </span>
            </label>
          @endforeach
        </div>

      </fieldset>
      @if ($formFields['person_to_person']['enabled'] && (isset($handoverOptions['pickup']) || isset($handoverOptions['self_drop'])))
      <label data-gift-order="{{ $formFields['person_to_person']['order'] }}" class="flex items-start gap-3 rounded-xl border border-secondary/40 bg-secondary-container/25 px-3.5 py-3 cursor-pointer has-[:checked]:border-secondary">
        <input type="checkbox" name="person_to_person" value="1" @checked(old('person_to_person')) class="mt-1 w-4 h-4 rounded text-secondary">
        <span class="space-y-0.5">
          <span class="block font-label text-label-lg text-on-surface inline-flex items-center gap-1"><span class="material-symbols-outlined text-[17px] text-secondary">handshake</span> {{ __t($formFields['person_to_person']['label']) }}</span>
          <span class="block font-body text-body-sm text-on-surface-variant">{{ __t($formFields['person_to_person']['hint']) }}</span>
        </span>
      </label>
      @endif

      {{-- v16 — বিভাগ → জেলা → উপজেলা → ইউনিয়ন ক্যাসকেড --}}
      @if($formFields['location']['enabled'])
      <div data-gift-order="{{ $formFields['location']['order'] }}" class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4 space-y-3">
        <x-location-cascade :value="auth()->user()" :required="$formFields['location']['required']" :labels="$formFields['location']['parts']" :area-label="$formFields['location']['label']" :detect-label="$formFields['location']['detect_label']" :detect-busy-label="$formFields['location']['detect_busy_label']" />
        @if($formFields['location']['hint'])<p class="font-body text-body-sm text-on-surface-variant">{{ __t($formFields['location']['hint']) }}</p>@endif
      </div>
      @endif

      @if($formFields['preferred_hub_id']['enabled'] && $safeHubEnabled)
      <div data-gift-order="{{ $formFields['preferred_hub_id']['order'] }}">
        <x-form.field name="preferred_hub_id" :label="__t($formFields['preferred_hub_id']['label'])" :required="$formFields['preferred_hub_id']['required']" type="select">
          <option value="">{{ __t($formFields['preferred_hub_id']['placeholder']) }}</option>
          @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected(old('preferred_hub_id') == $h->id)>{{ place($h) }}</option>@endforeach
        </x-form.field>
        @if($formFields['preferred_hub_id']['hint'])<p class="mt-1 text-xs text-on-surface-variant">{{ __t($formFields['preferred_hub_id']['hint']) }}</p>@endif
      </div>
      @endif
      @if($formFields['address_note']['enabled'])
      <div data-gift-order="{{ $formFields['address_note']['order'] }}">
        <x-form.field name="address_note" :label="__t($formFields['address_note']['label'])" :required="$formFields['address_note']['required']" :placeholder="__t($formFields['address_note']['placeholder'])" :value="old('address_note')" />
        @if($formFields['address_note']['hint'])<p class="mt-1 text-xs text-on-surface-variant">{{ __t($formFields['address_note']['hint']) }}</p>@endif
      </div>
      @endif

      <button data-gift-order="{{ $formFields['submit']['order'] }}" type="submit" class="w-full rounded-xl bg-primary px-5 py-3 font-label text-label-lg text-on-primary hover:bg-primary-hover">{{ __t($formFields['submit']['label']) }}</button>
    </form>
  </div>
@endsection

@push('scripts')
  <script>document.querySelectorAll('[data-gift-photo-limit]').forEach(input=>input.addEventListener('change',()=>{const max=Number(input.dataset.maxCount)||0,maxKb=Number(input.dataset.maxSizeKb)||0,files=[...input.files||[]],invalid=files.length>max||files.some(file=>file.size>maxKb*1024);if(invalid){input.setCustomValidity(files.length>max?'সর্বোচ্চ '+max+'টি নতুন ছবি বাছুন।':'প্রতিটি ছবি সর্বোচ্চ '+(maxKb/1024).toFixed(1)+'MB হতে পারবে।');input.reportValidity();input.value='';input.setCustomValidity('');}}));</script>
  @include('member.partials.gift-photo-dropzone-script')
  <script>(()=>{const form=document.querySelector('[data-gift-builder]');if(!form)return;[...form.querySelectorAll(':scope > [data-gift-order]')].sort((a,b)=>(Number(a.dataset.giftOrder)||0)-(Number(b.dataset.giftOrder)||0)).forEach(el=>form.append(el));})();</script>
@endpush
