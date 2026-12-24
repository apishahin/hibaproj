@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-wrap items-center justify-between gap-3">
      <div>
        <p class="font-label text-label-md text-on-surface-variant">{{ __t('বর্তমান অবস্থা') }}</p>
        <x-status-chip :tone="$listing->status === 'approved' ? 'success' : 'warning'">{{ $listing->statusLabel() }}</x-status-chip>
      </div>
      <a href="{{ route('listings.show', $listing) }}" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
        {{ __t('পাবলিক পেজ') }} <span class="material-symbols-outlined">open_in_new</span>
      </a>
    </div>

    <form method="POST" action="{{ route('listings.update', $listing) }}" enctype="multipart/form-data" data-gift-builder class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf @method('PUT')
      <div data-gift-order="{{ $formFields['title']['order'] }}" class="space-y-1">
        <x-form.field name="title" :label="__t($formFields['title']['label'])" :required="$formRules['title_required']" :minlength="$formRules['title_required'] ? $formRules['title_min'] : null" :maxlength="$formRules['title_max']" :placeholder="__t($formFields['title']['placeholder'])" :value="$listing->title" />
        <p class="text-xs text-on-surface-variant">{{ __t($formFields['title']['hint'] ?: ($formRules['title_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['title_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।')) ) }}</p>
      </div>
      @if($formFields['description']['enabled'])
      <div data-gift-order="{{ $formFields['description']['order'] }}" class="space-y-1">
        <x-form.field name="description" :label="__t($formFields['description']['label'])" type="textarea" :required="$formRules['description_required']" :minlength="$formRules['description_required'] ? $formRules['description_min'] : null" :maxlength="$formRules['description_max']" :rows="5" :placeholder="__t($formFields['description']['placeholder'])" :value="$listing->description" />
        <p class="text-xs text-on-surface-variant">{{ __t($formFields['description']['hint'] ?: ($formRules['description_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['description_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।')) ) }}</p>
      </div>
      @endif
      @include('member._gift-custom-fields')

      @if (! empty($listing->photos))
        <div class="flex flex-wrap gap-2">
          @foreach ($listing->photos as $photo)
            <img src="{{ asset('storage/'.$photo) }}" alt="{{ __t('বর্তমান ছবি') }}" class="w-20 h-20 rounded-lg object-cover border border-outline-variant">
          @endforeach
        </div>
      @endif
      @if($formFields['photos']['enabled'] && $photoUploadLimit > 0)
      <div data-gift-order="{{ $formFields['photos']['order'] }}" class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">{{ __t($formFields['photos']['label']) }} @if($photoRequired)<span class="text-error">*</span>@endif — {{ __t('সর্বোচ্চ') }} {{ $photoUploadLimit }} {{ __t('টি নতুন ছবি, প্রতিটি') }} {{ number_format($photoSettings['max_size_kb'] / 1024, 1) }}MB</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple @required($photoRequired)
               data-gift-photo-limit data-max-count="{{ $photoUploadLimit }}" data-max-size-kb="{{ $photoSettings['max_size_kb'] }}" class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
      </div>
      @elseif($formFields['photos']['enabled'])<p class="text-sm text-on-surface-variant">{{ __t('নির্ধারিত সর্বোচ্চ ছবির সংখ্যা পূর্ণ হয়েছে।') }}</p>
      @endif

      <div data-gift-order="{{ $formFields['category']['order'] }}">
        <x-form.field name="category_id" :label="__t($formFields['category']['label'])" type="select" required>
          <option value="">{{ __t($formFields['category']['placeholder']) }}</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($listing->category_id === $c->id)>{{ place($c) }}</option>@endforeach
        </x-form.field>
      </div>
      <div data-gift-order="{{ $formFields['condition']['order'] }}">
        <x-form.field name="condition" :label="__t($formFields['condition']['label'])" type="select" required>
          @foreach ($conditionOptions as $k => $option) @if($option['enabled'] || $listing->condition === $k)<option value="{{ $k }}" @selected($listing->condition === $k)>{{ __t($option['label']) }}</option>@endif @endforeach
        </x-form.field>
      </div>
      {{-- v16 — একাধিক হস্তান্তর ধরন --}}
      <fieldset data-gift-order="{{ $formFields['handover_modes']['order'] }}" class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">{{ __t($formFields['handover_modes']['label']) }}</legend>
        <p class="text-sm text-on-surface-variant">{{ __t($formFields['handover_modes']['hint']) }}</p>
        <div class="grid sm:grid-cols-2 gap-2">
          @foreach ($handoverOptions as $k => $opt)
            <label class="flex items-start gap-3 border border-outline-variant rounded-xl px-3.5 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed/60">
              <input type="checkbox" name="handover_modes[]" value="{{ $k }}"
                     @checked(in_array($k, old('handover_modes', $listing->handoverModes()), true))
                     class="mt-1 w-4 h-4 rounded text-primary">
              <span class="min-w-0">
                <span class="flex items-center gap-1 font-label text-label-lg text-on-surface">
                  <span class="material-symbols-outlined text-[17px] text-primary">{{ $opt['icon'] }}</span>{{ __t($opt['label']) }}
                </span>
                <span class="block font-body text-body-sm text-on-surface-variant">{{ __t($opt['hint']) }}</span>
              </span>
            </label>
          @endforeach
        </div>
      </fieldset>
      @if($formFields['person_to_person']['enabled'] && (isset($handoverOptions['pickup']) || isset($handoverOptions['self_drop'])))<label data-gift-order="{{ $formFields['person_to_person']['order'] }}" class="flex items-start gap-3 rounded-xl border border-secondary/40 bg-secondary-container/25 px-3.5 py-3 cursor-pointer has-[:checked]:border-secondary">
        <input type="checkbox" name="person_to_person" value="1" @checked(old('person_to_person', $listing->person_to_person)) class="mt-1 w-4 h-4 rounded text-secondary">
        <span class="space-y-0.5"><span class="block font-label text-label-lg text-on-surface">{{ __t($formFields['person_to_person']['label']) }}</span><span class="block text-sm text-on-surface-variant">{{ __t($formFields['person_to_person']['hint']) }}</span></span>
      </label>@endif

      @if($formFields['location']['enabled'])<div data-gift-order="{{ $formFields['location']['order'] }}" class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4">
        <x-location-cascade :value="$listing" :required="$formFields['location']['required']" :labels="$formFields['location']['parts']" :area-label="$formFields['location']['label']" :detect-label="$formFields['location']['detect_label']" :detect-busy-label="$formFields['location']['detect_busy_label']" />
        @if($formFields['location']['hint'])<p class="mt-2 text-xs text-on-surface-variant">{{ __t($formFields['location']['hint']) }}</p>@endif
      </div>@endif

      @if($formFields['preferred_hub_id']['enabled'] && $safeHubEnabled)<div data-gift-order="{{ $formFields['preferred_hub_id']['order'] }}"><x-form.field name="preferred_hub_id" :label="__t($formFields['preferred_hub_id']['label'])" :required="$formFields['preferred_hub_id']['required']" type="select">
        <option value="">{{ __t($formFields['preferred_hub_id']['placeholder']) }}</option>
        @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected($listing->preferred_hub_id === $h->id)>{{ place($h) }}</option>@endforeach
      </x-form.field></div>@endif
      @if($formFields['address_note']['enabled'])<div data-gift-order="{{ $formFields['address_note']['order'] }}"><x-form.field name="address_note" :label="__t($formFields['address_note']['label'])" :required="$formFields['address_note']['required']" :placeholder="__t($formFields['address_note']['placeholder'])" :value="$listing->address_note" /></div>@endif

      <div data-gift-order="{{ $formFields['submit']['order'] }}" class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">save</span> {{ __t($formFields['submit']['label']) }}
        </button>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">{{ __t('বাতিল') }}</a>
      </div>
    </form>

    <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('তালিকাটি প্রত্যাহার করতে চান?')"
          class="bg-error-container/30 border border-error/30 rounded-xl p-5 flex flex-wrap items-center justify-between gap-3">
      @csrf @method('DELETE')
      <p class="font-body text-body-sm text-on-error-container">{{ __t('তালিকাটি প্রকাশ্য থেকে সরিয়ে নিতে চাইলে প্রত্যাহার করুন।') }}</p>
      <button type="submit" class="inline-flex items-center gap-2 bg-error text-on-error rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">remove_circle</span> {{ __t('তালিকা প্রত্যাহার') }}
      </button>
    </form>
  </div>
@endsection

@push('scripts')
  <script>document.querySelectorAll('[data-gift-photo-limit]').forEach(input=>input.addEventListener('change',()=>{const max=Number(input.dataset.maxCount)||0, maxKb=Number(input.dataset.maxSizeKb)||0;const files=[...input.files||[]];const invalid=files.length>max||files.some(file=>file.size>maxKb*1024);if(invalid){input.setCustomValidity(files.length>max?'সর্বোচ্চ '+max+'টি ছবি বাছুন।':'প্রতিটি ছবি সর্বোচ্চ '+(maxKb/1024).toFixed(1)+'MB হতে পারবে।');input.reportValidity();input.value='';input.setCustomValidity('');}}));</script>
  <script>(()=>{const form=document.querySelector('[data-gift-builder]');if(!form)return;[...form.querySelectorAll(':scope > [data-gift-order]')].sort((a,b)=>(Number(a.dataset.giftOrder)||0)-(Number(b.dataset.giftOrder)||0)).forEach(el=>form.append(el));})();</script>
@endpush
