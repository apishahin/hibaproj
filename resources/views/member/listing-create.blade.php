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

    <form method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <div class="space-y-1"><x-form.field name="title" label="{{ __t('উপহারের নাম') }}" :required="$formRules['title_required']" :minlength="$formRules['title_required'] ? $formRules['title_min'] : null" placeholder="{{ __t('যেমন: কাঠের পড়ার টেবিল ও চেয়ার') }}" /><p class="text-xs text-on-surface-variant">{{ $formRules['title_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['title_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।') }}</p>@error('title')<p class="text-sm text-error">{{ $message }}</p>@enderror<button type="button" data-voice="title" class="rounded-lg border px-3 py-1.5 text-sm">🎙 {{ __t('বাংলায় ভয়েস টাইপিং') }}</button><span data-voice-status="title" class="text-xs text-on-surface-variant"></span></div>
      <div class="space-y-1"><x-form.field name="description" label="{{ __t('বিবরণ') }}" type="textarea" :required="$formRules['description_required']" :minlength="$formRules['description_required'] ? $formRules['description_min'] : null" :rows="5" placeholder="{{ __t('অবস্থা, ব্যবহারের সময়, কোনো মেরামতের প্রয়োজন আছে কি না — বিস্তারিত লিখুন।') }}" /><p class="text-xs text-on-surface-variant">{{ $formRules['description_required'] ? __t('অন্তত :n অক্ষর লিখুন।', [':n' => $formRules['description_min']]) : __t('ঐচ্ছিক — চাইলে ফাঁকা রাখতে পারেন।') }}</p>@error('description')<p class="text-sm text-error">{{ $message }}</p>@enderror<button type="button" data-voice="description" class="rounded-lg border px-3 py-1.5 text-sm">🎙 {{ __t('বাংলায় ভয়েস টাইপিং') }}</button><span data-voice-status="description" class="text-xs text-on-surface-variant"></span></div>
      @include('member._gift-custom-fields')

      <div class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">{{ __t('ছবি (সর্বোচ্চ ৪টি, প্রতিটি ৩MB)') }}</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               data-photo-input data-preview="photo-preview"
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        {{-- v18 — সরাসরি ক্যামেরা দিয়ে তোলার অপশন --}}
        <input id="photo-camera" type="file" accept="image/*" capture="environment" multiple class="hidden"
               data-photo-input data-preview="photo-preview">
        <div class="flex flex-wrap gap-2">
          <button type="button" onclick="document.getElementById('photo-camera').click()"
                  class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-3.5 py-2 font-label text-label-md text-on-surface hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px] text-primary">photo_camera</span> {{ __t('ক্যামেরা দিয়ে তুলুন') }}
          </button>
          <span class="font-body text-[12px] text-on-surface-variant self-center">{{ __t('ছবি নিজে থেকেই ছোট হয়ে সেভ হবে — কোয়ালিটি একই থাকবে।') }}</span>
        </div>

        {{-- v17 — ছবি বেছে নিলেই প্রিভিউ --}}
        <div id="photo-preview" class="grid grid-cols-4 gap-2"></div>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('পরিষ্কার আলোয় তোলা ছবি দিলে তালিকা দ্রুত অনুমোদিত হয়। ছবি না দিলেও তালিকা জমা দেওয়া যাবে।') }}</p>
        @error('photos.*')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="{{ __t('বিভাগ') }}" type="select" required>
          <option value="">{{ __t('নির্বাচন করুন') }}</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ place($c) }}</option>@endforeach
        </x-form.field>
        <x-form.field name="condition" label="{{ __t('অবস্থা') }}" type="select" required>
          @foreach (\App\Models\Listing::CONDITIONS as $k => $v)<option value="{{ $k }}" @selected(old('condition') === $k)>{{ __t($v) }}</option>@endforeach
        </x-form.field>
      </div>

      {{-- v16 — দাতা একাধিক হস্তান্তর ধরন টিক করতে পারবে --}}
      <fieldset class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">{{ __t('আপনি কীভাবে দিতে চান?') }} <span class="text-error">*</span></legend>
        <p class="font-body text-body-sm text-on-surface-variant -mt-1">{{ __t('একাধিক টিক দিতে পারেন — যেটা সুবিধা, সেটাই হবে।') }}</p>
        @error('handover_modes')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror

        <div class="grid sm:grid-cols-2 gap-2">
          @foreach (\App\Models\Listing::enabledHandoverOptions() as $k => $opt)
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

        @if (setting_bool('intent.pickup', true) || setting_bool('intent.self_drop', true))
        <label class="flex items-start gap-3 rounded-xl border border-secondary/40 bg-secondary-container/25 px-3.5 py-3 cursor-pointer has-[:checked]:border-secondary">
          <input type="checkbox" name="person_to_person" value="1" @checked(old('person_to_person'))
                 class="mt-1 w-4 h-4 rounded text-secondary">
          <span class="space-y-0.5">
            <span class="block font-label text-label-lg text-on-surface inline-flex items-center gap-1">
              <span class="material-symbols-outlined text-[17px] text-secondary">handshake</span> {{ __t('ব্যক্তি-থেকে-ব্যক্তি হস্তান্তর') }}
            </span>
            <span class="block font-body text-body-sm text-on-surface-variant">
              {{ __t('দাতা ও গ্রহীতা সরাসরি দেখা করে জিনিস নিতে পারবে — মাঝে কাউকে লাগবে না। চাইলে প্ল্যাটফর্মের নিরাপদ হাব ও PIN যাচাইও ব্যবহার করা যাবে।') }}
            </span>
          </span>
        </label>
        @endif
      </fieldset>

      {{-- v16 — বিভাগ → জেলা → উপজেলা → ইউনিয়ন ক্যাসকেড --}}
      <div class="rounded-xl border border-outline-variant/70 bg-surface-container-low/40 p-4 space-y-3">
        <x-location-cascade :value="$listing ?? null" />
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ __t('“আমার এলাকা শনাক্ত করুন” চাপলে ব্রাউজার অনুমতি চাইবে — অনুমতি দিলে নিকটবর্তী উপজেলা নিজে বেছে নেবে এবং গ্রহীতারা প্রতিটি উপহারের') }} <strong>{{ __t('দূরত্ব (কিমি)') }}</strong> {{ __t('দেখতে পাবে। অনুমতি না দিলেও সব ঠিকঠাক কাজ করবে।') }}
        </p>
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="preferred_hub_id" label="{{ __t('পছন্দের সেফ হাব') }}" type="select">
          <option value="">{{ __t('যেকোনো নিকটস্থ হাব') }}</option>
          @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected(old('preferred_hub_id') == $h->id)>{{ place($h) }}</option>@endforeach
        </x-form.field>
        <x-form.field name="address_note" label="{{ __t('অতিরিক্ত নির্দেশনা (ঐচ্ছিক)') }}" placeholder="{{ __t('যেমন: ধানমন্ডি লেকের পাশে') }}" />
      </div>

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">{{ __t('তালিকা জমা দিন') }}</button>
    </form>
  </div>
@endsection

@push('scripts')
<script>(()=>{document.querySelectorAll('[data-voice]').forEach(button=>button.addEventListener('click',()=>{const field=document.querySelector(`[name="${button.dataset.voice}"]`),status=document.querySelector(`[data-voice-status="${button.dataset.voice}"]`),Speech=window.SpeechRecognition||window.webkitSpeechRecognition;if(!Speech){status.textContent='{{ __t("এই ব্রাউজারে ভয়েস টাইপিং সমর্থিত নয়; হাতে লিখুন।") }}';return}try{const recognition=new Speech();recognition.lang='bn-BD';recognition.interimResults=false;recognition.maxAlternatives=1;status.textContent='{{ __t("শুনছি…") }}';recognition.onresult=e=>{const text=e.results[0][0].transcript;const start=field.selectionStart??field.value.length,end=field.selectionEnd??start;const left=field.value.slice(0,start),right=field.value.slice(end);const insert=(left&&!/\s$/.test(left)?' ':'')+text+(right&&!/^\s/.test(right)?' ':'');field.setRangeText(insert,start,end,'end');field.dispatchEvent(new Event('input',{bubbles:true}));status.textContent='{{ __t("কথা লেখায় যোগ হয়েছে।") }}'};recognition.onerror=()=>status.textContent='{{ __t("মাইক্রোফোন অনুমতি বা সংযোগ পাওয়া যায়নি। অনুমতি দিয়ে আবার চেষ্টা করুন, অথবা হাতে লিখুন।") }}';recognition.onend=()=>{if(status.textContent==='{{ __t("শুনছি…") }}')status.textContent=''};recognition.start()}catch(e){status.textContent='{{ __t("ভয়েস টাইপিং শুরু করা যায়নি; হাতে লিখুন।") }}'}}))})();</script>
@endpush
