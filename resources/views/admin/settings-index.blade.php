@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      @foreach ($groups as $key => $g)
        <a href="{{ url('/admin/settings/' . $key) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  {{ $key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span> {{ __t($g['label']) }}
        </a>
      @endforeach
    </div>

    <form method="POST" action="{{ url('/admin/settings/' . $group) }}" enctype="multipart/form-data" data-theme-preview-form
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      @method('PUT')

      <div class="flex items-center gap-2 pb-3 border-b border-outline-variant">
        <span class="material-symbols-outlined text-primary">{{ $groups[$group]['icon'] }}</span>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t($groups[$group]['label']) }}</h2>
      </div>

      @if ($group === 'general')
        <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('ব্রাউজার ও সাইটের পরিচিতি') }}</p>
          <p>{{ __t('সাইটের নাম ব্রাউজার ট্যাবের শিরোনাম, পেজের শিরোনাম এবং সাইটের ব্র্যান্ডিংয়ে ব্যবহৃত হবে। PNG, JPG বা WebP-তে বর্গাকার আইকন আপলোড করুন; সর্বোচ্চ ১MB।') }}</p>
        </div>
      @endif

      @if ($group === 'seo')
        <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('সার্চ ও social share') }}</p>
          <p>{{ __t('Title suffix ব্রাউজার ও পেজের শিরোনামে যোগ হয়। হোমপেজের social share title শুধু Open Graph/Twitter preview-তে ব্যবহৃত হয়; উপহার বা সদস্যের নিজস্ব পেজ-টাইটেল অক্ষুণ্ণ থাকে। Social description কোনো পেজের নিজস্ব বর্ণনা না থাকলে ব্যবহার হবে। WhatsApp/Facebook-সহ social preview-তে পরিবর্তন দেখাতে তাদের cache refresh বা পুনরায় scrape করতে হতে পারে।') }}</p>
        </div>
      @endif

      @if ($group === 'features')
        <div class="rounded-xl border border-secondary/30 bg-secondary-container/40 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('হস্তান্তর বন্ধ করলে কী হবে') }}</p>
          <p>{{ __t('এটি নতুন অনুরোধ/প্রস্তাব বন্ধ করবে। চলমান হস্তান্তর মুছবে না বা থামাবে না—পক্ষগুলো বিদ্যমান প্রস্তাব, বাতিল বা PIN যাচাই সম্পন্ন করতে পারবে। হাবের তালিকা/সক্রিয়তা আলাদা “হাব” প্যানেলে; সেফ হাব ও কাস্টম পাবলিক পদ্ধতি, তারিখ পরে ঠিক করা এখানে নিয়ন্ত্রণ করা হয়। অন্তত একটি স্থান-পদ্ধতি চালু রাখুন।') }}</p>
          <p>{{ __t('সেটিংস সংরক্ষণের কার্যকলাপ audit log-এ রেকর্ড হয়।') }}</p>
        </div>
      @endif

      @if ($group === 'listings')
        <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('উপহার অনুরোধের যোগ্যতা') }}</p>
          <p>{{ __t('শর্ত চালু থাকলে সদস্যকে প্রথমে নির্ধারিত সংখ্যক উপহার প্রকাশিত ও অনুমোদিত করাতে হবে। ০ সক্রিয় অনুরোধ-সীমা মানে একসাথে যত খুশি অনুরোধ করা যাবে।') }}</p>
          <p>{{ __t('শর্ত বন্ধ করলে প্রকাশিত উপহারের ন্যূনতম নিয়ম উঠে যাবে; সর্বোচ্চ সক্রিয় অনুরোধের সীমা আলাদা সেটিং হিসেবে কার্যকর থাকবে।') }}</p>
        </div>
      @endif

      @if ($group === 'geo')
        <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('লোকেশন কীভাবে কাজ করে') }}</p>
          <p>{{ __t('আইপি থেকে পাওয়া এলাকা আনুমানিক; এটি শুধু কাছের ফলাফল সাজাতে সাহায্য করে। ব্রাউজারের সুনির্দিষ্ট GPS কখনো পেজ খুললেই চাওয়া হবে না—ব্যবহারকারী GPS বাটনে চাপলেই browser permission চাইবে। এলাকাটি নিজে বেছে নেওয়াও যাবে।') }}</p>
          <p>{{ __t('স্বয়ংক্রিয় আনুমানিক এলাকা না চাইলে “আইপি থেকে আনুমানিক এলাকা নিজে থেকে ধরো” বন্ধ করুন।') }}</p>
        </div>
      @endif

      @if ($group === 'device_review')
        <div class="rounded-xl border border-secondary/30 bg-secondary-container/40 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-md">{{ __t('গুরুত্বপূর্ণ সীমা') }}</p>
          <p>{{ __t('ওয়েব/PWA-তে এটি একই browser profile-এর random first-party cookie token দেখে সম্ভাব্য একাধিক account admin review-তে পাঠায়। IP বা shared Wi‑Fi দিয়ে কাউকে চিহ্নিত বা আটকানো হয় না; কোনো account স্বয়ংক্রিয়ভাবে ban হয় না। Browser data মুছে ফেললে বা অন্য browser ব্যবহার করলে একই device শনাক্ত নাও হতে পারে।') }}</p>
          <p>{{ __t('বাস্তব device/app attestation ভবিষ্যতের Flutter app integration-এর জন্য; সেটি না আসা পর্যন্ত এই তালিকার সিদ্ধান্ত admin নিজে নেবেন।') }}</p>
          @can('users.manage')
            <a href="{{ route('admin.device-reviews.index') }}" class="inline-flex min-h-10 items-center gap-1 font-label text-label-md text-primary hover:underline">{{ __t('ডিভাইস review queue খুলুন') }} →</a>
          @endcan
        </div>
      @endif

      @if ($group === 'otp' && app()->environment('production'))
        <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-on-surface" role="alert">
          {{ __t('নিরাপত্তার জন্য লাইভ সাইটে ডেমো OTP বাধ্যতামূলকভাবে বন্ধ। কোড শুধু কনফিগার করা SMS/ইমেইল চ্যানেলে যাবে; স্ক্রিন বা API-তে প্রকাশ হবে না।') }}
        </div>
      @endif

      @if ($group === 'theme')

      <section data-theme-preview aria-live="polite" class="md:col-span-2 rounded-2xl border border-outline-variant p-4 sm:p-5" style="--preview-primary:#005846;--preview-on-primary:#ffffff;--preview-primary-hover:#0f836a;--preview-secondary:#8a4b08;--preview-surface:#f7faf8;background:var(--preview-surface)">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div>
            <h3 class="font-headline text-title-md text-on-surface">{{ __t('লাইভ রঙের প্রিভিউ') }}</h3>
            <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('রঙ বদলালে এখানে সঙ্গে সঙ্গে নমুনা দেখাবে; সংরক্ষণ না করা পর্যন্ত সাইটে পরিবর্তন হবে না।') }}</p>
          </div>
          <span class="rounded-full px-3 py-1 font-label text-label-sm" data-preview-secondary style="background:var(--preview-secondary);color:#fff">{{ __t('সহযোগিতার রং') }}</span>
        </div>
        <article class="mt-4 rounded-xl border border-outline-variant bg-white p-4 sm:p-5">
          <div class="flex items-start gap-3">
            <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-xl font-label text-label-lg" data-preview-primary style="background:var(--preview-primary);color:var(--preview-on-primary)">হী</span>
            <div class="min-w-0 flex-1">
              <p class="font-label text-label-sm text-on-surface-variant">{{ __t('একটি পণ্য ভাগাভাগি') }}</p>
              <h4 class="mt-1 font-headline text-title-md text-on-surface">{{ __t('আপনার অপ্রয়োজনীয় জিনিস, কারও নতুন শুরু') }}</h4>
              <p class="mt-1 font-body text-body-sm text-on-surface-variant">{{ __t('উপহারটি বিনামূল্যে দিন, যত্নের সঙ্গে গ্রহণ করুন।') }}</p>
            </div>
          </div>
          <div class="mt-4 flex flex-wrap items-center gap-2">
            <button type="button" data-preview-button class="rounded-xl px-4 py-2 font-label text-label-md" style="background:var(--preview-primary);color:var(--preview-on-primary)">{{ __t('উপহার দেখুন') }}</button>
            <button type="button" data-preview-hover class="rounded-xl px-4 py-2 font-label text-label-md" style="background:var(--preview-primary-hover);color:var(--preview-on-primary)">{{ __t('হোভার অবস্থা') }}</button>
            <button type="button" class="rounded-xl border border-outline-variant bg-white px-4 py-2 font-label text-label-md text-on-surface">{{ __t('বিস্তারিত') }}</button>
            <span class="ml-auto font-mono text-[11px] text-on-surface-variant" data-preview-values></span>
          </div>
        </article>
      </section>
      @endif

      @if ($group === 'notify')
        <div class="rounded-xl border border-primary/30 bg-primary-fixed/40 p-4 font-body text-body-sm text-on-surface space-y-1">
          <p class="font-label text-label-lg inline-flex items-center gap-1.5">
            <span class="material-symbols-outlined text-[18px] text-primary">notifications_active</span> {{ __t('কীভাবে কাজ করে') }}
          </p>
          <p>· <b>{{ __t('ইন-অ্যাপ') }}</b> {{ __t('নোটিফিকেশন সবসময় চালু — বেল আইকনে দেখা যাবে।') }}</p>
          <p>· <b>{{ __t('ইমেইল') }}</b> {{ __t('চালু করতে আগে “ইমেইল / SMTP” ট্যাবে তথ্য দিয়ে সেভ করুন, তারপর এখানে টিক দিন।') }}</p>
          <p>· <b>SMS</b>{{ __t('এর জন্য “OTP ও SMS” ট্যাবে API key দিয়ে ডেমো মোড বন্ধ করুন — খরচ বাঁচাতে দিনে সর্বোচ্চ কতটি SMS যাবে সেটাও এখানে ঠিক করবেন।') }}</p>
          <p>{{ __t('· শেষে') }} <a href="{{ route('admin.maintenance') }}" class="text-primary hover:underline">{{ __t('ব্যাকআপ ও ক্যাশে → ইমেইল ও SMS যাচাই') }}</a> {{ __t('থেকে টেস্ট পাঠিয়ে নিন।') }}</p>
        </div>
      @endif

      @if ($group === 'popup')
        <div class="rounded-xl border border-primary/30 bg-primary-fixed/40 p-4 font-body text-body-sm text-on-surface">
          <p class="font-label text-label-lg">{{ __t('ঘোষণা বা প্রচারের জন্য ব্যবহার করুন — চালু না করলে দর্শকরা পপআপ দেখবেন না।') }}</p>
          <p class="mt-1 text-on-surface-variant">{{ __t('দেখানোর বিলম্ব হলো খোলার আগে অপেক্ষা; দেখানোর সময় হলো খোলার পর কতক্ষণ থাকবে। সময় ০ হলে দর্শক নিজে বন্ধ না করা পর্যন্ত থাকবে।') }}</p>
          <p class="mt-1 text-on-surface-variant">{{ __t('কাস্টম বাটনের লেখা দিলে ছবির/লেখার বদলে আলাদা বাটনটি লিংক হবে। বাটনের লেখা খালি থাকলে আগের মতো পুরো পপআপে লিংক থাকবে। বাটন দেখাতে লিংকও দিতে হবে।') }}</p>
          <p class="mt-1 text-on-surface-variant">{{ __t('বাটনের পেছনের রং, লেখার রং এবং ছোট/মাঝারি/বড় আকার এখান থেকেই ঠিক করুন। পড়তে সুবিধা হয় এমন দুইটি রং বেছে নিন।') }}</p>
        </div>
      @endif

      @if ($group === 'api')
        @include('admin.settings-api-fields')
      @else
      @foreach ($groups[$group]['fields'] as $key => $meta)
        @php($field = str_replace('.', '_', $key))
        @if ($meta['type'] === 'bool')
          <label class="flex items-start gap-3 font-body text-body-md text-on-surface">
            <input type="checkbox" name="{{ $field }}" value="1" @checked($values[$key])
                   class="mt-1 w-4 h-4 rounded border-outline text-primary">
            <span>
              {{ __t($meta['label']) }}
              <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
            </span>
          </label>
        @elseif ($meta['type'] === 'textarea')
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            <textarea id="{{ $field }}" name="{{ $field }}" rows="4"
                      class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-[13px]">{{ $values[$key] }}</textarea>
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @elseif (in_array($meta['type'], ['image', 'file'], true))
          <div class="space-y-2">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            @if ($values[$key])
              <img src="{{ str_starts_with($values[$key], 'http') ? $values[$key] : \App\Support\Media::url($values[$key]) }}"
                   alt="" class="h-24 rounded-lg border border-outline-variant object-cover">
            @endif
            <input id="{{ $field }}" name="{{ $field }}" type="file" accept="image/*"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <input type="hidden" name="{{ $field }}_existing" value="{{ $values[$key] }}">
            @if ($group === 'popup' && $key === 'popup.image' && filled($values[$key]))
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-error">
                <input type="checkbox" name="popup_image_clear" value="1" class="rounded border-outline">
                {{ __t('বর্তমান পপআপের ছবি সরিয়ে দিন') }}
              </label>
            @endif
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @elseif ($meta['type'] === 'select')
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            <select id="{{ $field }}" name="{{ $field }}"
                    class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
              @foreach (($meta['options'] ?? []) as $optVal => $optLabel)
                <option value="{{ $optVal }}" @selected((string) $values[$key] === (string) $optVal)>{{ __t($optLabel) }}</option>
              @endforeach
            </select>
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @elseif ($meta['type'] === 'color')
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            <div class="flex items-center gap-2">
              <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ $values[$key] }}"
                     placeholder="#0f766e"
                     class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-[13px]">
              <input type="color" value="{{ $values[$key] ?: '#0f766e' }}" aria-label="{{ __t('রঙ বাছুন') }}"
                     oninput="this.previousElementSibling.value = this.value"
                     class="w-12 h-11 rounded-lg border border-outline-variant bg-surface p-1">
            </div>
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @elseif ($group === 'theme' && in_array($key, ['theme.primary', 'theme.on_primary', 'theme.primary_hover', 'theme.secondary', 'theme.surface'], true))
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            <div class="flex items-center gap-2">
              <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ $values[$key] }}" data-theme-color-value="{{ $field }}"
                     class="flex-1 rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-mono text-[13px]">
              <input type="color" value="{{ preg_match('/^#(?:[0-9a-fA-F]{3}){1,2}$/', (string) $values[$key]) ? $values[$key] : $meta['default'] }}"
                     data-theme-color-picker="{{ $field }}" aria-label="{{ __t('রঙ বাছুন') }}" class="w-12 h-11 rounded-lg border border-outline-variant bg-surface p-1">
            </div>
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @else
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ __t($meta['label']) }}</label>
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $meta['type'] === 'number' ? 'number' : ($meta['type'] === 'password' ? 'password' : 'text') }}"
                   value="{{ $meta['type'] === 'password' ? '' : $values[$key] }}"
                   @if($meta['type'] === 'number') min="{{ $meta['min'] ?? 0 }}" max="{{ $meta['max'] ?? 999 }}" @endif
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @endif
      @endforeach
      @endif

      @if ($group === 'storage')
        {{-- v25 — ক্লাউড স্টোরেজ: সংযোগ পরীক্ষা ও পুরোনো ছবি স্থানান্তর --}}
        <div class="rounded-xl border border-outline-variant bg-surface-container-low p-4 space-y-2">
          <p class="font-label text-label-lg text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">cloud_done</span> {{ __t('সংযোগ ও স্থানান্তর') }}
          </p>
          <p class="font-body text-body-sm text-on-surface-variant">
            {{ __t('মানগুলো সেভ করার পর “সংযোগ পরীক্ষা” চাপলে একটি ছোট ফাইল আপলোড-ডাউন করে দেখা হয়। ঠিক থাকলে “পুরোনো ছবি ক্লাউডে পাঠান” চাপুন।') }}
          </p>
          <div class="flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.settings.storage.test') }}" class="inline">
              @csrf
              <button class="inline-flex items-center gap-1.5 rounded-lg bg-primary text-on-primary px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">speed</span> {{ __t('সংযোগ পরীক্ষা') }}
              </button>
            </form>
            <form method="POST" action="{{ route('admin.settings.storage.migrate') }}" class="inline"
                  onsubmit="return confirm('{{ __t('সব পুরোনো ছবি ক্লাউডে কপি করা হবে। চালিয়ে যাবেন?') }}')">
              @csrf
              <button class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant px-4 py-2 font-label text-label-md">
                <span class="material-symbols-outlined text-[18px]">upload</span> {{ __t('পুরোনো ছবি ক্লাউডে পাঠান') }}
              </button>
            </form>
            <a href="{{ route('admin.settings.system') }}" class="inline-flex items-center gap-1.5 rounded-lg border border-outline-variant px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">description</span> {{ __t('Drive ব্যাকআপ এখনই') }}
            </a>
          </div>
          <p class="font-body text-[12px] text-on-surface-variant">
            {{ __t('এখন ব্যবহৃত ডিস্ক:') }} <b>{{ \App\Support\Media::disk() }}</b>
            @if (\App\Support\Media::onCloud()) · {{ __t('ক্লাউড চালু') }} @else · {{ __t('সার্ভারের লোকাল ফোল্ডার') }} @endif
          </p>
        </div>
      @endif

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংরক্ষণ করুন') }}
        </button>
        <a href="{{ route('admin.settings.system') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">monitor_heart</span> {{ __t('সিস্টেম হেলথ') }}
        </a>
      </div>

      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">info</span>
        {{ __t('পরিবর্তন সঙ্গে সঙ্গে সাইটে কার্যকর হয় — কোনো কোড এডিট বা সার্ভার রিস্টার্ট লাগে না।') }}
      </p>
    </form>
  </div>

@if ($group === 'theme')
@push('scripts')
<script>
(() => {
  const form = document.querySelector('[data-theme-preview-form]');
  if (!form) return;
  const preview = form.querySelector('[data-theme-preview]');
  const validHex = (value) => /^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/i.test(value.trim());
  const normalize = (value) => value.length === 4 ? '#' + [...value.slice(1)].map((c) => c + c).join('') : value;
  const keys = ['theme_primary', 'theme_on_primary', 'theme_primary_hover', 'theme_secondary', 'theme_surface'];
  const refresh = (key, source) => {
    const text = form.querySelector(`[data-theme-color-value="${key}"]`);
    const picker = form.querySelector(`[data-theme-color-picker="${key}"]`);
    if (!text || !picker) return;
    if (source === picker) text.value = picker.value;
    const value = text.value.trim();
    text.setAttribute('aria-invalid', String(value !== '' && !validHex(value)));
    if (!validHex(value)) return;
    const color = normalize(value);
    picker.value = color;
    const property = {theme_primary:'--preview-primary',theme_on_primary:'--preview-on-primary',theme_primary_hover:'--preview-primary-hover',theme_secondary:'--preview-secondary',theme_surface:'--preview-surface'}[key];
    preview.style.setProperty(property, color);
    if (key === 'theme_surface') preview.style.backgroundColor = color;
    if (key === 'theme_primary') preview.querySelectorAll('[data-preview-primary], [data-preview-button]').forEach((el) => el.style.backgroundColor = color);
    if (key === 'theme_primary_hover') preview.querySelector('[data-preview-hover]').style.backgroundColor = color;
    if (key === 'theme_on_primary') preview.querySelectorAll('[data-preview-primary], [data-preview-button]').forEach((el) => el.style.color = color);
    if (key === 'theme_secondary') preview.querySelector('[data-preview-secondary]').style.backgroundColor = color;
    const labels = {theme_primary:'প্রধান',theme_on_primary:'লেখা',theme_primary_hover:'হোভার',theme_secondary:'সহায়ক',theme_surface:'পটভূমি'};
    preview.querySelector('[data-preview-values]').textContent = keys.map((item) => { const field = form.querySelector('[data-theme-color-value="' + item + '"]'); return field ? labels[item] + ' ' + field.value : ''; }).filter(Boolean).join(' · ');
  };
  keys.forEach((key) => {
    const text = form.querySelector(`[data-theme-color-value="${key}"]`);
    const picker = form.querySelector(`[data-theme-color-picker="${key}"]`);
    if (!text || !picker) return;
    text.addEventListener('input', () => refresh(key, text));
    picker.addEventListener('input', () => refresh(key, picker));
    picker.addEventListener('change', () => refresh(key, picker));
    refresh(key, text);
  });
})();
</script>
@endpush
@endif

@endsection
