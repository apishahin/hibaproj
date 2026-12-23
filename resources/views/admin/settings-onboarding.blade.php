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

    <div class="rounded-xl border border-primary/25 bg-primary-fixed/30 p-4 font-body text-body-sm text-on-surface space-y-1">
      <p class="font-label text-label-md">{{ __t('এই সেটিংস কী নিয়ন্ত্রণ করে') }}</p>
      <p>{{ __t('এখানে চালু/বন্ধ ও বাধ্যতামূলক/ঐচ্ছিক করা ফিল্ডগুলো onboarding-এ এবং সার্ভার-সাইড validation-এ একইভাবে কার্যকর হবে। কাস্টম উত্তরেরা ব্যক্তিগত; সদস্য নিজের প্রোফাইল থেকে এবং users.manage অনুমতিসম্পন্ন অ্যাডমিন সদস্য তালিকা থেকে দেখতে ও সম্পাদনা করতে পারবেন।') }}</p>
    </div>

    @if ($errors->any())
      <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-error" role="alert">
        <p class="font-label">{{ __t('ফর্মে কিছু সমস্যা আছে:') }}</p>
        <ul class="list-disc pl-5 mt-1 space-y-1">
          @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.settings.update', ['group' => 'onboarding']) }}"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 sm:p-6 space-y-6">
      @csrf
      @method('PUT')

      <section class="space-y-3">
        <div>
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('মূল ফিল্ড') }}</h2>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নাম, এলাকা, সদস্যের আগ্রহ এবং কমিউনিটি সনদ—প্রতিটি আলাদাভাবে নিয়ন্ত্রণ করুন।') }}</p>
        </div>
        <div class="divide-y divide-outline-variant rounded-xl border border-outline-variant">
          @foreach ($baseFields as $key => $field)
            <div class="grid gap-3 sm:grid-cols-[minmax(0,1fr)_auto_auto] sm:items-center p-4">
              <div>
                <p class="font-label text-label-md text-on-surface">{{ __t($field['label']) }}</p>
                <code class="font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
              </div>
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="base_fields[{{ $key }}][enabled]" value="1" @checked($field['enabled']) data-onboarding-enabled class="w-4 h-4 rounded border-outline text-primary">
                {{ __t('দেখাও') }}
              </label>
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="base_fields[{{ $key }}][required]" value="1" @checked($field['required']) @disabled(!$field['enabled']) data-onboarding-required class="w-4 h-4 rounded border-outline text-primary">
                {{ __t('বাধ্যতামূলক') }}
              </label>
            </div>
          @endforeach
        </div>
      </section>

      <section class="space-y-3">
        <div class="flex flex-wrap items-end justify-between gap-3">
          <div>
            <h2 class="font-headline text-title-md text-on-surface">{{ __t('কাস্টম ফিল্ড') }}</h2>
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সর্বোচ্চ ৩০টি। Dropdown অপশনগুলো আলাদা লাইনে লিখুন। ক্রম কম হলে ফর্মে আগে দেখাবে।') }}</p>
          </div>
          <button type="button" id="add-onboarding-field" class="inline-flex min-h-10 items-center gap-1.5 rounded-xl bg-primary text-on-primary px-4 py-2 font-label text-label-md">
            <span class="material-symbols-outlined text-[18px]">add</span>{{ __t('ফিল্ড যোগ করুন') }}
          </button>
        </div>

        <div id="onboarding-custom-fields" class="space-y-3">
          @foreach ($customFields as $index => $field)
            <div class="onboarding-custom-field rounded-xl border border-outline-variant p-4 space-y-4" data-custom-field>
              <input type="hidden" name="custom_fields[{{ $index }}][key]" value="{{ $field['key'] }}">
              <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="space-y-1 lg:col-span-2">
                  <label class="font-label text-label-sm text-on-surface">{{ __t('ফিল্ডের নাম') }}</label>
                  <input name="custom_fields[{{ $index }}][label]" value="{{ $field['label'] }}" required maxlength="100" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                </div>
                <div class="space-y-1">
                  <label class="font-label text-label-sm text-on-surface">{{ __t('ধরন') }}</label>
                  <select name="custom_fields[{{ $index }}][type]" data-field-type class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                    @foreach (\App\Support\OnboardingForm::CUSTOM_TYPES as $type)
                      <option value="{{ $type }}" @selected($field['type'] === $type)>{{ ['text' => __t('ছোট লেখা'), 'textarea' => __t('অনুচ্ছেদ'), 'select' => __t('Dropdown'), 'checkbox' => __t('Checkbox'), 'number' => __t('সংখ্যা'), 'date' => __t('তারিখ')][$type] }}</option>
                    @endforeach
                  </select>
                </div>
                <div class="space-y-1">
                  <label class="font-label text-label-sm text-on-surface">{{ __t('ক্রম') }}</label>
                  <input type="number" name="custom_fields[{{ $index }}][order]" value="{{ $field['order'] }}" min="0" max="999" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                </div>
              </div>

              <div data-options-container @class(['space-y-1', 'hidden' => $field['type'] !== 'select'])>
                <label class="font-label text-label-sm text-on-surface">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}</label>
                <textarea name="custom_fields[{{ $index }}][options]" rows="3" maxlength="2000" placeholder="{{ __t('প্রথম অপশন') }}&#10;{{ __t('দ্বিতীয় অপশন') }}" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ implode("\n", $field['options']) }}</textarea>
              </div>

              <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-3">
                <div class="flex flex-wrap gap-5">
                  <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                    <input type="checkbox" name="custom_fields[{{ $index }}][enabled]" value="1" @checked($field['enabled']) data-onboarding-enabled class="w-4 h-4 rounded border-outline text-primary">{{ __t('দেখাও') }}
                  </label>
                  <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                    <input type="checkbox" name="custom_fields[{{ $index }}][required]" value="1" @checked($field['required']) @disabled(!$field['enabled']) data-onboarding-required class="w-4 h-4 rounded border-outline text-primary">{{ __t('বাধ্যতামূলক') }}
                  </label>
                </div>
                <button type="button" data-remove-field class="inline-flex items-center gap-1 rounded-lg px-3 py-2 font-label text-label-sm text-error hover:bg-error/5">
                  <span class="material-symbols-outlined text-[18px]">delete</span>{{ __t('মুছে ফেলুন') }}
                </button>
              </div>
            </div>
          @endforeach
        </div>

        <p class="font-body text-[12px] text-on-surface-variant">{{ __t('ফিল্ড মুছে ফেললে কনফিগারেশন থেকে সরবে। আগে সংরক্ষিত ব্যক্তিগত উত্তর ডাটাবেসে থাকবে, তবে আর onboarding-এ দেখানো হবে না।') }}</p>
      </section>

      <div class="flex flex-wrap items-center gap-3 border-t border-outline-variant pt-4">
        <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span>{{ __t('সংরক্ষণ করুন') }}
        </button>
        <a href="{{ route('admin.users') }}" class="inline-flex min-h-11 items-center gap-2 rounded-xl border border-outline-variant px-5 py-2.5 font-label text-label-md">{{ __t('সদস্যদের উত্তর সম্পাদনা') }}</a>
      </div>
    </form>
  </div>

  <template id="onboarding-field-template">
    <div class="onboarding-custom-field rounded-xl border border-outline-variant p-4 space-y-4" data-custom-field>
      <input type="hidden" name="custom_fields[__INDEX__][key]" value="">
      <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
        <div class="space-y-1 lg:col-span-2">
          <label class="font-label text-label-sm text-on-surface">{{ __t('ফিল্ডের নাম') }}</label>
          <input name="custom_fields[__INDEX__][label]" required maxlength="100" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        </div>
        <div class="space-y-1">
          <label class="font-label text-label-sm text-on-surface">{{ __t('ধরন') }}</label>
          <select name="custom_fields[__INDEX__][type]" data-field-type class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <option value="text">{{ __t('ছোট লেখা') }}</option><option value="textarea">{{ __t('অনুচ্ছেদ') }}</option><option value="select">{{ __t('Dropdown') }}</option><option value="checkbox">{{ __t('Checkbox') }}</option><option value="number">{{ __t('সংখ্যা') }}</option><option value="date">{{ __t('তারিখ') }}</option>
          </select>
        </div>
        <div class="space-y-1">
          <label class="font-label text-label-sm text-on-surface">{{ __t('ক্রম') }}</label>
          <input type="number" name="custom_fields[__INDEX__][order]" value="__INDEX__" min="0" max="999" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        </div>
      </div>
      <div data-options-container class="space-y-1 hidden">
        <label class="font-label text-label-sm text-on-surface">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}</label>
        <textarea name="custom_fields[__INDEX__][options]" rows="3" maxlength="2000" placeholder="{{ __t('প্রথম অপশন') }}&#10;{{ __t('দ্বিতীয় অপশন') }}" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm"></textarea>
      </div>
      <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant pt-3">
        <div class="flex flex-wrap gap-5">
          <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface"><input type="checkbox" name="custom_fields[__INDEX__][enabled]" value="1" checked data-onboarding-enabled class="w-4 h-4 rounded border-outline text-primary">{{ __t('দেখাও') }}</label>
          <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface"><input type="checkbox" name="custom_fields[__INDEX__][required]" value="1" data-onboarding-required class="w-4 h-4 rounded border-outline text-primary">{{ __t('বাধ্যতামূলক') }}</label>
        </div>
        <button type="button" data-remove-field class="inline-flex items-center gap-1 rounded-lg px-3 py-2 font-label text-label-sm text-error hover:bg-error/5"><span class="material-symbols-outlined text-[18px]">delete</span>{{ __t('মুছে ফেলুন') }}</button>
      </div>
    </div>
  </template>

  <script>
    (() => {
      const list = document.getElementById('onboarding-custom-fields');
      const template = document.getElementById('onboarding-field-template');
      const add = document.getElementById('add-onboarding-field');
      let nextIndex = {{ count($customFields) ? max(array_keys($customFields)) + 1 : 0 }};

      function syncField(block) {
        const enabled = block.querySelector('[data-onboarding-enabled]');
        const required = block.querySelector('[data-onboarding-required]');
        if (required) required.disabled = !enabled?.checked;
        const type = block.querySelector('[data-field-type]')?.value;
        block.querySelector('[data-options-container]')?.classList.toggle('hidden', type !== 'select');
      }

      list?.addEventListener('change', event => {
        const block = event.target.closest('[data-custom-field]');
        if (block) syncField(block);
      });
      list?.addEventListener('click', event => {
        if (event.target.closest('[data-remove-field]')) event.target.closest('[data-custom-field]')?.remove();
      });
      list?.querySelectorAll('[data-custom-field]').forEach(syncField);

      add?.addEventListener('click', () => {
        if (list.querySelectorAll('[data-custom-field]').length >= 30) {
          alert(@json(__t('সর্বোচ্চ ৩০টি কাস্টম ফিল্ড যোগ করা যাবে।')));
          return;
        }
        const html = template.innerHTML.replaceAll('__INDEX__', String(nextIndex++));
        const wrapper = document.createElement('div');
        wrapper.innerHTML = html.trim();
        const block = wrapper.firstElementChild;
        list.appendChild(block);
        syncField(block);
        block.querySelector('input[name$="[label]"]')?.focus();
      });
    })();
  </script>
@endsection
