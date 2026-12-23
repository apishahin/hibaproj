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

    <form method="POST" action="{{ route('listings.update', $listing) }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf @method('PUT')
      <div class="space-y-1"><x-form.field name="title" label="{{ __t('উপহারের নাম') }}" :required="$formRules['title_required']" :minlength="$formRules['title_required'] ? $formRules['title_min'] : null" :value="$listing->title" /><p class="text-xs text-on-surface-variant">{{ $formRules['title_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['title_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।') }}</p>@error('title')<p class="text-sm text-error">{{ $message }}</p>@enderror<button type="button" data-voice="title" class="rounded-lg border px-3 py-1.5 text-sm">🎙 {{ __t('বাংলায় ভয়েস টাইপিং') }}</button><span data-voice-status="title" class="text-xs text-on-surface-variant"></span></div>
      <div class="space-y-1"><x-form.field name="description" label="{{ __t('বিবরণ') }}" type="textarea" :required="$formRules['description_required']" :minlength="$formRules['description_required'] ? $formRules['description_min'] : null" :rows="5" :value="$listing->description" /><p class="text-xs text-on-surface-variant">{{ $formRules['description_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['description_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।') }}</p>@error('description')<p class="text-sm text-error">{{ $message }}</p>@enderror<button type="button" data-voice="description" class="rounded-lg border px-3 py-1.5 text-sm">🎙 {{ __t('বাংলায় ভয়েস টাইপিং') }}</button><span data-voice-status="description" class="text-xs text-on-surface-variant"></span></div>
      @include('member._gift-custom-fields')

      @if (! empty($listing->photos))
        <div class="flex flex-wrap gap-2">
          @foreach ($listing->photos as $photo)
            <img src="{{ asset('storage/'.$photo) }}" alt="{{ __t('বর্তমান ছবি') }}" class="w-20 h-20 rounded-lg object-cover border border-outline-variant">
          @endforeach
        </div>
      @endif
      <div class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">{{ __t('নতুন ছবি যোগ করুন') }}</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="{{ __t('বিভাগ') }}" type="select" required>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($listing->category_id === $c->id)>{{ place($c) }}</option>@endforeach
        </x-form.field>
        <x-form.field name="condition" label="{{ __t('অবস্থা') }}" type="select" required>
          @foreach (\App\Models\Listing::CONDITIONS as $k => $v)<option value="{{ $k }}" @selected($listing->condition === $k)>{{ __t($v) }}</option>@endforeach
        </x-form.field>
      </div>
      {{-- v16 — একাধিক হস্তান্তর ধরন --}}
      <fieldset class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">{{ __t('আপনি কীভাবে দিতে চান?') }}</legend>
        <div class="grid sm:grid-cols-2 gap-2">
          @foreach (\App\Models\Listing::HANDOVER_OPTIONS as $k => $opt)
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
        <label class="flex items-start gap-3 rounded-xl border border-secondary/40 bg-secondary-container/25 px-3.5 py-3 cursor-pointer has-[:checked]:border-secondary">
          <input type="checkbox" name="person_to_person" value="1" @checked(old('person_to_person', $listing->person_to_person)) class="mt-1 w-4 h-4 rounded text-secondary">
          <span class="block font-label text-label-lg text-on-surface">{{ __t('ব্যক্তি-থেকে-ব্যক্তি হস্তান্তর') }}</span>
        </label>
        <input type="hidden" name="handover_mode" value="{{ $listing->handover_mode }}">
      </fieldset>

      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4">
        <x-location-cascade :value="$listing" />
      </div>

      <x-form.field name="preferred_hub_id" label="{{ __t('পছন্দের সেফ হাব') }}" type="select">
        <option value="">{{ __t('যেকোনো নিকটস্থ হাব') }}</option>
        @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected($listing->preferred_hub_id === $h->id)>{{ place($h) }}</option>@endforeach
      </x-form.field>
      <x-form.field name="address_note" label="{{ __t('অতিরিক্ত নির্দেশনা') }}" :value="$listing->address_note" />

      <div class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">save</span> {{ __t('পরিবর্তন সংরক্ষণ') }}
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
<script>(()=>{document.querySelectorAll('[data-voice]').forEach(button=>button.addEventListener('click',()=>{const field=document.querySelector(`[name="${button.dataset.voice}"]`),status=document.querySelector(`[data-voice-status="${button.dataset.voice}"]`),Speech=window.SpeechRecognition||window.webkitSpeechRecognition;if(!Speech){status.textContent='{{ __t("এই ব্রাউজারে ভয়েস টাইপিং সমর্থিত নয়; হাতে লিখুন।") }}';return}try{const recognition=new Speech();recognition.lang='bn-BD';recognition.interimResults=false;recognition.maxAlternatives=1;status.textContent='{{ __t("শুনছি…") }}';recognition.onresult=e=>{const text=e.results[0][0].transcript;const start=field.selectionStart??field.value.length,end=field.selectionEnd??start;const left=field.value.slice(0,start),right=field.value.slice(end);const insert=(left&&!/\s$/.test(left)?' ':'')+text+(right&&!/^\s/.test(right)?' ':'');field.setRangeText(insert,start,end,'end');field.dispatchEvent(new Event('input',{bubbles:true}));status.textContent='{{ __t("কথা লেখায় যোগ হয়েছে।") }}'};recognition.onerror=()=>status.textContent='{{ __t("মাইক্রোফোন অনুমতি বা সংযোগ পাওয়া যায়নি। অনুমতি দিয়ে আবার চেষ্টা করুন, অথবা হাতে লিখুন।") }}';recognition.onend=()=>{if(status.textContent==='{{ __t("শুনছি…") }}')status.textContent=''};recognition.start()}catch(e){status.textContent='{{ __t("ভয়েস টাইপিং শুরু করা যায়নি; হাতে লিখুন।") }}'}}))})();</script>
@endpush
