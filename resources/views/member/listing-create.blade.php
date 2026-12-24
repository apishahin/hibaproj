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
      @include('member._gift-custom-fields')

      @if($formFields['photos']['enabled'])
      <div data-gift-order="{{ $formFields['photos']['order'] }}" class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">{{ __t($formFields['photos']['label']) }} @if($photoRequired)<span class="text-error">*</span>@endif ({{ __t('সর্বোচ্চ') }} {{ $photoSettings['max_count'] }} {{ __t('টি, প্রতিটি') }} {{ number_format($photoSettings['max_size_kb'] / 1024, 1) }}MB)</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple @required($photoRequired)
               data-photo-input data-gift-photo-limit data-max-count="{{ $photoUploadLimit }}" data-max-size-kb="{{ $photoSettings['max_size_kb'] }}" data-preview="photo-preview"
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        {{-- v18 — সরাসরি ক্যামেরা দিয়ে তোলার অপশন --}}
        <input id="photo-camera" type="file" accept="image/*" capture="environment" multiple class="hidden"
               data-photo-input data-gift-photo-limit data-max-count="{{ $photoUploadLimit }}" data-max-size-kb="{{ $photoSettings['max_size_kb'] }}" data-preview="photo-preview">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="document.getElementById('photo-camera').click()"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_camera</span> {{ __t($photoSettings['camera_label']) }}
          </button>
          <span class="font-body text-[12px] text-on-surface-variant self-center">{{ __t('ছবি নিজে থেকেই ছোট হয়ে সেভ হবে — কোয়ালিটি একই থাকবে।') }}</span>
        </div>

        {{-- v17 — ছবি বেছে নিলেই প্রিভিউ --}}
        <div id="photo-preview" class="grid grid-cols-4 gap-2"></div>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t($formFields['photos']['hint'] ?: 'ছবি না দিলেও তালিকা জমা দেওয়া যাবে।') }}</p>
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
      <fieldset data-gift-order="{{ $formFields['handover_modes']['order'] }}" class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">{{ __t($formFields['handover_modes']['label']) }} <span class="text-error">*</span></legend>
        <p class="font-body text-body-sm text-on-surface-variant -mt-1">{{ __t($formFields['handover_modes']['hint']) }}</p>
        @error('handover_modes')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror

        <div class="grid sm:grid-cols-2 gap-2">
          @foreach ($handoverOptions as $k => $opt)
            <label class="flex items-start gap-3 border border-outline-variant rounded-xl px-3.5 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/60 transition-colors">
              <input type="checkbox" name="handover_modes[]" value="{{ $k }}"
                     @checked(in_array($k, old('handover_modes', \App\Models\Listing::defaultHandoverModes()), true))
                     class="mt-1 w-4 h-4 rounded text-primary">
              <span class="space-y-0.5 min-w-0">
                <span class="flex items-center gap-1 font-label text-label-lg text-on-surface">
                  <span class="material-symbols-outlined text-[17px] text-primary">{{ $opt['icon'] }}</span>{{ __t($opt['label']) }}
                </span>
                <span class="block font-body text-body-sm text-on-surface-variant">{{ __t($opt['hint']) }}</span>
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
        <x-location-cascade :value="$listing ?? null" :required="$formFields['location']['required']" :labels="$formFields['location']['parts']" :area-label="$formFields['location']['label']" :detect-label="$formFields['location']['detect_label']" :detect-busy-label="$formFields['location']['detect_busy_label']" />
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
  <script>document.querySelectorAll('[data-gift-photo-limit]').forEach(input=>input.addEventListener('change',()=>{const max=Number(input.dataset.maxCount)||0, maxKb=Number(input.dataset.maxSizeKb)||0;const files=[...input.files||[]];const invalid=files.length>max||files.some(file=>file.size>maxKb*1024);if(invalid){input.setCustomValidity(files.length>max?'সর্বোচ্চ '+max+'টি ছবি বাছুন।':'প্রতিটি ছবি সর্বোচ্চ '+(maxKb/1024).toFixed(1)+'MB হতে পারবে।');input.reportValidity();input.value='';input.setCustomValidity('');}}));</script>
  <script>(()=>{const form=document.querySelector('[data-gift-builder]');if(!form)return;[...form.querySelectorAll(':scope > [data-gift-order]')].sort((a,b)=>(Number(a.dataset.giftOrder)||0)-(Number(b.dataset.giftOrder)||0)).forEach(el=>form.append(el));const camera=document.getElementById('photo-camera'),photos=document.getElementById('photos');camera?.addEventListener('change',()=>{if(!camera.files?.length||!photos)return;const max=Number(camera.dataset.maxCount)||0, files=[...photos.files,...camera.files];if(files.length>max){alert('সর্বোচ্চ '+max+'টি ছবি বাছুন।');camera.value='';return;}const transfer=new DataTransfer();files.forEach(file=>transfer.items.add(file));photos.files=transfer.files;photos.dispatchEvent(new Event('change',{bubbles:true}));camera.value='';});})();</script>
@endpush
