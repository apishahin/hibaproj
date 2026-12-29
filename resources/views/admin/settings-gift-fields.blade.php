@extends('layouts.admin')
@section('content')
<div class="mx-auto max-w-6xl space-y-5 pb-24">
  <nav aria-label="{{ __t('সেটিংস বিভাগ') }}" class="-mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
    @foreach($groups as $key=>$g)
      <a href="{{ url('/admin/settings/'.$key) }}" @if($key===$group) aria-current="page" @endif class="shrink-0 rounded-full border px-4 py-2 text-sm font-label {{ $key===$group?'border-primary bg-primary text-on-primary':'border-outline-variant bg-surface-container-lowest text-on-surface hover:bg-surface-container-low' }}">{{ __t($g['label']) }}</a>
    @endforeach
  </nav>

  <header class="rounded-2xl border border-primary/20 bg-primary-fixed/30 p-4 sm:p-5">
    <div class="flex items-start gap-3">
      <span class="material-symbols-outlined rounded-xl bg-surface/70 p-2 text-primary" aria-hidden="true">tune</span>
      <div class="min-w-0">
        <h1 class="font-headline text-title-lg text-on-surface">{{ __t('উপহার ফর্ম সাজান') }}</h1>
        <p class="mt-1 max-w-3xl text-sm leading-6 text-on-surface-variant">{{ __t('যে অংশ বদলাতে চান সেটি খুলুন। পরিবর্তনগুলো উপহার জমা দেওয়ার ফর্ম ও সার্ভারের যাচাই—দুই জায়গাতেই প্রয়োগ হবে।') }}</p>
        <div class="mt-3 flex flex-wrap gap-2">
          <a href="{{ url('/admin/categories') }}" class="rounded-lg bg-surface/80 px-3 py-2 text-sm font-label text-primary hover:bg-surface">{{ __t('ক্যাটাগরি ব্যবস্থাপনা') }} <span aria-hidden="true">↗</span></a>
          <a href="{{ url('/admin/locations/manage') }}" class="rounded-lg bg-surface/80 px-3 py-2 text-sm font-label text-primary hover:bg-surface">{{ __t('অবস্থান তালিকা') }} <span aria-hidden="true">↗</span></a>
          <a href="{{ url('/admin/hubs') }}" class="rounded-lg bg-surface/80 px-3 py-2 text-sm font-label text-primary hover:bg-surface">{{ __t('সেফ হাব তালিকা') }} <span aria-hidden="true">↗</span></a>
        </div>
        <p class="mt-3 flex items-start gap-2 text-xs leading-5 text-on-surface-variant"><span class="material-symbols-outlined text-base text-primary" aria-hidden="true">info</span><span>{{ __t('ক্যাটাগরি ও অবস্থা আবশ্যক। অন্তত একটি হস্তান্তর পদ্ধতি চালু রাখতে হবে।') }}</span></p>
      </div>
    </div>
  </header>

  @if($errors->any())
    <div role="alert" class="rounded-xl border border-error/30 bg-error-container/30 p-4 text-sm text-error">
      <p class="mb-1 font-label">{{ __t('সেটিংস সংরক্ষণ হয়নি। নিচের বিষয়গুলো ঠিক করুন:') }}</p>
      @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
  @endif

  <form method="POST" action="{{ route('admin.settings.update',['group'=>'gift_form']) }}" class="space-y-4" id="gift-form-settings">@csrf @method('PUT')
    <details open id="gift-limits" class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 sm:p-5">
        <span class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-fixed/50 text-primary"><span class="material-symbols-outlined" aria-hidden="true">text_fields</span></span><span><strong class="block font-headline text-title-md">{{ __t('শিরোনাম ও বিবরণের সীমা') }}</strong><span class="mt-0.5 block text-xs text-on-surface-variant">{{ __t('কোনটি আবশ্যক এবং কত অক্ষর লেখা যাবে') }}</span></span></span>
        <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
      </summary>
      <div class="grid gap-3 border-t border-outline-variant/60 p-4 sm:grid-cols-2 sm:p-5">
        @foreach(['title'=>'শিরোনাম','description'=>'বিবরণ'] as $key=>$label)
          <article class="rounded-xl border border-outline-variant/70 bg-surface p-4">
            <h3 class="font-label text-label-lg">{{ __t($label) }}</h3>
            <label class="mt-3 inline-flex min-h-11 cursor-pointer items-center gap-3 text-sm"><input type="checkbox" name="{{ $key }}_required" value="1" @checked($formRules[$key.'_required']) class="h-4 w-4 accent-primary">{{ __t('বাধ্যতামূলক') }}</label>
            <div class="mt-3 grid grid-cols-2 gap-3">
              <label class="text-xs font-label text-on-surface-variant">{{ __t('সর্বনিম্ন অক্ষর') }}<input type="number" min="1" max="{{ $key==='title'?'120':'3000' }}" name="{{ $key }}_min" value="{{ $formRules[$key.'_min'] }}" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
              <label class="text-xs font-label text-on-surface-variant">{{ __t('সর্বোচ্চ অক্ষর') }}<input type="number" min="1" max="{{ $key==='title'?'120':'3000' }}" name="{{ $key }}_max" value="{{ $formRules[$key.'_max'] }}" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
            </div>
          </article>
        @endforeach
      </div>
    </details>

    <details id="gift-fields" class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 sm:p-5">
        <span class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-secondary-container/60 text-secondary"><span class="material-symbols-outlined" aria-hidden="true">edit_note</span></span><span><strong class="block font-headline text-title-md">{{ __t('মূল ফিল্ডের নাম ও প্রদর্শন') }}</strong><span class="mt-0.5 block text-xs text-on-surface-variant">{{ __t('লেবেল, placeholder, সহায়ক লেখা, ক্রম ও দৃশ্যমানতা') }}</span></span></span>
        <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
      </summary>
      <div class="space-y-3 border-t border-outline-variant/60 p-3 sm:p-5">
        <p class="rounded-lg bg-surface-container-low p-3 text-xs leading-5 text-on-surface-variant">{{ __t('ক্রমের সংখ্যা কম হলে ফর্মে আগে দেখাবে। বিভাগ, অবস্থা ও হস্তান্তরের মূল ফিল্ড লুকানো যাবে না।') }}</p>
        <div class="grid gap-3 xl:grid-cols-2">
          @foreach($formFields as $key=>$field)
            <details class="group rounded-xl border border-outline-variant/70 bg-surface">
              <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 p-3 sm:p-4">
                <span class="min-w-0"><strong class="block truncate font-label">{{ __t($field['label']) }}</strong><span class="mt-1 flex flex-wrap gap-1.5 text-[11px]">
                  <span class="rounded-full bg-surface-container-low px-2 py-1">{{ __t('ক্রম') }} {{ $field['order'] }}</span>
                  @if($field['enabled'])<span class="rounded-full bg-primary-fixed/60 px-2 py-1 text-primary">{{ __t('চালু') }}</span>@else<span class="rounded-full bg-surface-container-low px-2 py-1 text-on-surface-variant">{{ __t('লুকানো') }}</span>@endif
                  @if(in_array($key,['title','category','condition','handover_modes','submit'],true))<span class="rounded-full bg-tertiary-container/50 px-2 py-1">{{ __t('মূল ফিল্ড') }}</span>@endif
                </span></span>
                <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
              </summary>
              <div class="space-y-3 border-t border-outline-variant/60 p-3 sm:p-4">
                <input type="hidden" name="form_fields[{{ $key }}][enabled]" value="0">
                <div class="flex flex-wrap items-center justify-between gap-2">
                  @if(!in_array($key,['title','category','condition','handover_modes','submit'],true))
                    <label class="inline-flex min-h-11 cursor-pointer items-center gap-3 text-sm"><input type="checkbox" name="form_fields[{{ $key }}][enabled]" value="1" @checked($field['enabled']) class="h-4 w-4 accent-primary">{{ __t('ফর্মে দেখাও') }}</label>
                  @else
                    <input type="hidden" name="form_fields[{{ $key }}][enabled]" value="1"><span class="text-xs text-on-surface-variant">{{ __t('এটি আবশ্যক মূল ফিল্ড') }}</span>
                  @endif
                  @if(in_array($key,['photos','location','preferred_hub_id','address_note'],true))
                    <label class="inline-flex min-h-11 cursor-pointer items-center gap-3 text-sm"><input type="checkbox" name="form_fields[{{ $key }}][required]" value="1" @checked($field['required']) class="h-4 w-4 accent-primary">{{ __t('দেখালে বাধ্যতামূলক') }}</label>
                  @endif
                </div>
                <label class="block text-xs font-label text-on-surface-variant">{{ __t('ফিল্ডের নাম') }}<input maxlength="100" name="form_fields[{{ $key }}][label]" value="{{ $field['label'] }}" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                <div class="grid gap-3 sm:grid-cols-2">
                  <label class="block text-xs font-label text-on-surface-variant">{{ __t('Placeholder') }}<input maxlength="180" name="form_fields[{{ $key }}][placeholder]" value="{{ $field['placeholder'] }}" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                  <label class="block text-xs font-label text-on-surface-variant">{{ __t('ফর্মে ক্রম') }}<input type="number" min="0" max="999" name="form_fields[{{ $key }}][order]" value="{{ $field['order'] }}" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                </div>
                <label class="block text-xs font-label text-on-surface-variant">{{ __t('সহায়ক লেখা') }}<textarea maxlength="300" name="form_fields[{{ $key }}][hint]" rows="2" class="mt-1 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-base text-on-surface">{{ $field['hint'] }}</textarea></label>
                @if($key==='photos')
                  <div class="grid gap-3 sm:grid-cols-2">
                    <label class="block text-xs font-label text-on-surface-variant">{{ __t('ক্যামেরা বাটনের নাম') }}<input name="form_fields[photos][camera_label]" value="{{ $field['camera_label'] }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                    <label class="block text-xs font-label text-on-surface-variant">{{ __t('সর্বোচ্চ ছবির সংখ্যা (১–৪)') }}<input type="number" min="1" max="4" name="form_fields[photos][max_count]" value="{{ $field['max_count'] }}" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                    <label class="block text-xs font-label text-on-surface-variant sm:col-span-2">{{ __t('প্রতি ছবির সর্বোচ্চ KB') }}<input type="number" min="100" max="10240" name="form_fields[photos][max_size_kb]" value="{{ $field['max_size_kb'] }}" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                  </div>
                @endif
                @if($key==='location')
                  <fieldset class="space-y-3 rounded-xl bg-surface-container-low p-3"><legend class="px-1 text-xs font-label">{{ __t('অবস্থান ফিল্ডের নাম') }}</legend>
                    <div class="grid gap-3 sm:grid-cols-2"><label class="text-xs text-on-surface-variant">{{ __t('এলাকা শনাক্ত বাটন') }}<input name="form_fields[location][detect_label]" value="{{ $field['detect_label'] }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label><label class="text-xs text-on-surface-variant">{{ __t('অবস্থান খোঁজার সময় লেখা') }}<input name="form_fields[location][detect_busy_label]" value="{{ $field['detect_busy_label'] }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label></div>
                    <div class="grid gap-3 sm:grid-cols-2">@foreach($field['parts'] as $part=>$partLabel)<label class="text-xs text-on-surface-variant">{{ $part }}<input name="form_fields[location][parts][{{ $part }}]" value="{{ $partLabel }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>@endforeach</div>
                  </fieldset>
                @endif
              </div>
            </details>
          @endforeach
        </div>
      </div>
    </details>

    <details id="gift-conditions" class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 sm:p-5">
        <span class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-tertiary-container/60 text-tertiary"><span class="material-symbols-outlined" aria-hidden="true">fact_check</span></span><span><strong class="block font-headline text-title-md">{{ __t('অবস্থার অপশন') }}</strong><span class="mt-0.5 block text-xs text-on-surface-variant">{{ __t('নাম, চালু/বন্ধ, প্রদর্শনের ক্রম ও ডিফল্ট') }}</span></span></span>
        <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
      </summary>
      <div class="space-y-4 border-t border-outline-variant/60 p-3 sm:p-5">
        <p class="rounded-lg bg-surface-container-low p-3 text-xs leading-5 text-on-surface-variant">{{ __t('অন্তত একটি অবস্থা চালু রাখুন। নতুন উপহারের জন্য ডিফল্ট অবস্থা বেছে নিন।') }}</p>
        <label class="block max-w-xl text-xs font-label text-on-surface-variant">{{ __t('নতুন উপহারের ডিফল্ট অবস্থা') }}<select name="condition_default" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 text-base text-on-surface">@foreach($conditionOptions as $key=>$option)@if($option['enabled'])<option value="{{ $key }}" @selected($option['default'])>{{ $option['label'] }}</option>@endif @endforeach</select></label>
        <div class="grid gap-3 sm:grid-cols-2">
          @foreach($conditionOptions as $key=>$option)
            <article class="rounded-xl border border-outline-variant/70 bg-surface p-4">
              <div class="flex flex-wrap items-center justify-between gap-2"><h3 class="font-label">{{ __t($option['label']) }}</h3><div class="flex flex-wrap gap-3"><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="condition_options[{{ $key }}][enabled]" value="1" @checked($option['enabled']) class="h-4 w-4 accent-primary">{{ __t('চালু') }}</label><span class="rounded-full bg-surface-container-low px-2 py-1 text-xs">{{ $option['default']?__t('ডিফল্ট'):__t('ঐচ্ছিক') }}</span></div></div>
              <label class="mt-3 block text-xs font-label text-on-surface-variant">{{ __t('ফর্মে দেখানো নাম') }}<input name="condition_options[{{ $key }}][label]" value="{{ $option['label'] }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
              <label class="mt-3 block max-w-40 text-xs font-label text-on-surface-variant">{{ __t('প্রদর্শনের ক্রম') }}<input type="number" name="condition_options[{{ $key }}][order]" value="{{ $option['order'] }}" min="0" max="999" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
            </article>
          @endforeach
        </div>
      </div>
    </details>

    <details id="gift-handover" class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 sm:p-5">
        <span class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-secondary-container/60 text-secondary"><span class="material-symbols-outlined" aria-hidden="true">handshake</span></span><span><strong class="block font-headline text-title-md">{{ __t('হস্তান্তর পেজ সেটিংস') }}</strong><span class="mt-0.5 block text-xs text-on-surface-variant">{{ __t('পদ্ধতি চালু/বন্ধ, ডিফল্ট ও প্রদর্শনের ক্রম') }}</span></span></span>
        <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
      </summary>
      <div class="space-y-4 border-t border-outline-variant/60 p-3 sm:p-5">
        <p class="rounded-lg bg-surface-container-low p-3 text-xs leading-5 text-on-surface-variant">{{ __t('এখানে কোনো পদ্ধতি চালু/বন্ধ করলে সেটি উপহার ফর্মে অনুমোদন এবং হস্তান্তর বিস্তারিত পাতায় প্রযোজ্য হবে। “ডিফল্ট” শুধু নতুন উপহারে আগে থেকে নির্বাচিত থাকবে; একাধিক ডিফল্ট রাখা যায়। অন্তত একটি পদ্ধতি চালু ও ডিফল্ট রাখুন।') }}</p>
        <div class="grid gap-3 xl:grid-cols-2">
          @foreach($handoverOptions as $key=>$option)
            <article class="rounded-xl border border-outline-variant/70 bg-surface p-4">
              <div class="flex flex-wrap items-center justify-between gap-2"><h3 class="font-label">{{ __t($option['label']) }}</h3><div class="flex flex-wrap gap-3"><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="handover_options[{{ $key }}][enabled]" value="1" @checked($option['enabled']) class="h-4 w-4 accent-primary">{{ __t('চালু') }}</label><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="handover_options[{{ $key }}][default]" value="1" @checked($option['enabled'] && $option['default']) class="h-4 w-4 accent-primary">{{ __t('ডিফল্ট') }}</label></div></div>
              <label class="mt-3 block text-xs font-label text-on-surface-variant">{{ __t('ফর্মে দেখানো নাম') }}<input name="handover_options[{{ $key }}][label]" value="{{ $option['label'] }}" maxlength="80" required class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
              <label class="mt-3 block text-xs font-label text-on-surface-variant">{{ __t('সহায়ক বর্ণনা') }}<input name="handover_options[{{ $key }}][hint]" value="{{ $option['hint'] }}" maxlength="200" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
              <label class="mt-3 block max-w-40 text-xs font-label text-on-surface-variant">{{ __t('প্রদর্শনের ক্রম') }}<input type="number" name="handover_options[{{ $key }}][order]" value="{{ $option['order'] }}" min="0" max="999" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
            </article>
          @endforeach
        </div>
      </div>
    </details>

    <details id="gift-custom-fields" class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest">
      <summary class="flex cursor-pointer list-none items-center justify-between gap-3 p-4 sm:p-5">
        <span class="flex min-w-0 items-center gap-3"><span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-primary-fixed/50 text-primary"><span class="material-symbols-outlined" aria-hidden="true">add_box</span></span><span><strong class="block font-headline text-title-md">{{ __t('নিজস্ব ফিল্ড') }}</strong><span class="mt-0.5 block text-xs text-on-surface-variant">{{ __t('সর্বোচ্চ ৩০টি · Dropdown অপশন প্রতি লাইনে একটি') }}</span></span></span>
        <span class="material-symbols-outlined shrink-0 text-on-surface-variant" aria-hidden="true">expand_more</span>
      </summary>
      <div class="space-y-4 border-t border-outline-variant/60 p-3 sm:p-5">
        <div class="flex flex-wrap items-center justify-between gap-3"><p class="text-sm text-on-surface-variant">{{ __t('উপহারের ফর্মে অতিরিক্ত তথ্য জানতে নতুন ফিল্ড যোগ করুন।') }}</p><button type="button" id="gift-add" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-primary px-4 py-2 font-label text-sm text-on-primary hover:bg-primary-hover"><span aria-hidden="true">＋</span>{{ __t('ফিল্ড যোগ করুন') }}</button></div>
        <p id="gift-empty" @if(count($customFields)) hidden @endif class="rounded-xl border border-dashed border-outline-variant p-5 text-center text-sm text-on-surface-variant">{{ __t('এখনও কোনো নিজস্ব ফিল্ড নেই। চাইলে “ফিল্ড যোগ করুন” চাপুন।') }}</p>
        <div id="gift-fields" class="space-y-3">
          @foreach($customFields as $i=>$field)
            <details open data-gift-field class="rounded-xl border border-outline-variant/70 bg-surface">
              <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 p-3 sm:p-4"><span class="min-w-0"><strong class="block truncate font-label">{{ $field['label'] }}</strong><span class="mt-1 block text-xs text-on-surface-variant">{{ ['text'=>__t('ছোট লেখা'),'textarea'=>__t('অনুচ্ছেদ'),'select'=>'Dropdown','checkbox'=>__t('Checkbox'),'number'=>__t('সংখ্যা'),'date'=>__t('তারিখ')][$field['type']] }} · {{ $field['enabled']?__t('চালু'):__t('বন্ধ') }}{{ $field['required']?' · '.__t('বাধ্যতামূলক'):'' }}</span></span><span class="material-symbols-outlined text-on-surface-variant" aria-hidden="true">expand_more</span></summary>
              <div class="space-y-3 border-t border-outline-variant/60 p-3 sm:p-4"><input type="hidden" name="custom_fields[{{ $i }}][key]" value="{{ $field['key'] }}">
                <div class="grid gap-3 sm:grid-cols-2"><label class="block text-xs font-label text-on-surface-variant sm:col-span-2">{{ __t('ফিল্ডের নাম') }}<input required maxlength="100" name="custom_fields[{{ $i }}][label]" value="{{ $field['label'] }}" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                  <label class="block text-xs font-label text-on-surface-variant">{{ __t('ফিল্ডের ধরন') }}<select name="custom_fields[{{ $i }}][type]" data-gift-type class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface">@foreach(\App\Support\GiftListingForm::TYPES as $type)<option value="{{ $type }}" @selected($field['type']===$type)>{{ ['text'=>__t('ছোট লেখা'),'textarea'=>__t('অনুচ্ছেদ'),'select'=>'Dropdown','checkbox'=>__t('Checkbox'),'number'=>__t('সংখ্যা'),'date'=>__t('তারিখ')][$type] }}</option>@endforeach</select></label>
                  <label class="block text-xs font-label text-on-surface-variant">{{ __t('প্রদর্শনের ক্রম') }}<input type="number" name="custom_fields[{{ $i }}][order]" value="{{ $field['order'] }}" min="0" max="999" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label></div>
                <label class="block text-xs font-label text-on-surface-variant">{{ __t('Placeholder') }}<input name="custom_fields[{{ $i }}][placeholder]" value="{{ $field['placeholder'] }}" maxlength="180" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                <label class="block text-xs font-label text-on-surface-variant">{{ __t('সহায়ক লেখা') }}<input name="custom_fields[{{ $i }}][hint]" value="{{ $field['hint'] }}" maxlength="300" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label>
                <div data-gift-options class="{{ $field['type']==='select'?'':'hidden' }}"><label class="block text-xs font-label text-on-surface-variant">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}<textarea name="custom_fields[{{ $i }}][options]" rows="3" class="mt-1 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-base text-on-surface">{{ implode("\n",$field['options']) }}</textarea></label></div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant/60 pt-3"><div class="flex flex-wrap gap-x-5"><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="custom_fields[{{ $i }}][enabled]" value="1" @checked($field['enabled']) class="h-4 w-4 accent-primary">{{ __t('চালু') }}</label><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="custom_fields[{{ $i }}][required]" value="1" @checked($field['required']) class="h-4 w-4 accent-primary">{{ __t('বাধ্যতামূলক') }}</label></div><button type="button" data-gift-remove class="min-h-10 rounded-lg px-3 text-sm font-label text-error hover:bg-error-container/30">{{ __t('এই ফিল্ড মুছুন') }}</button></div>
              </div>
            </details>
          @endforeach
        </div>
      </div>
    </details>

    <template id="gift-template"><details open data-gift-field class="rounded-xl border border-outline-variant/70 bg-surface"><summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-3 p-3 sm:p-4"><span><strong data-gift-title class="block font-label">{{ __t('নতুন ফিল্ড') }}</strong><span class="mt-1 block text-xs text-on-surface-variant">{{ __t('চালু') }}</span></span><span class="material-symbols-outlined text-on-surface-variant" aria-hidden="true">expand_more</span></summary><div class="space-y-3 border-t border-outline-variant/60 p-3 sm:p-4"><input type="hidden" name="custom_fields[__I__][key]" value=""><div class="grid gap-3 sm:grid-cols-2"><label class="block text-xs font-label text-on-surface-variant sm:col-span-2">{{ __t('ফিল্ডের নাম') }}<input required maxlength="100" name="custom_fields[__I__][label]" data-gift-label class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label><label class="block text-xs font-label text-on-surface-variant">{{ __t('ফিল্ডের ধরন') }}<select name="custom_fields[__I__][type]" data-gift-type class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"><option value="text">{{ __t('ছোট লেখা') }}</option><option value="textarea">{{ __t('অনুচ্ছেদ') }}</option><option value="select">Dropdown</option><option value="checkbox">{{ __t('Checkbox') }}</option><option value="number">{{ __t('সংখ্যা') }}</option><option value="date">{{ __t('তারিখ') }}</option></select></label><label class="block text-xs font-label text-on-surface-variant">{{ __t('প্রদর্শনের ক্রম') }}<input type="number" name="custom_fields[__I__][order]" value="__I__" min="0" max="999" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label></div><label class="block text-xs font-label text-on-surface-variant">{{ __t('Placeholder') }}<input name="custom_fields[__I__][placeholder]" maxlength="180" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label><label class="block text-xs font-label text-on-surface-variant">{{ __t('সহায়ক লেখা') }}<input name="custom_fields[__I__][hint]" maxlength="300" class="mt-1 min-h-11 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 text-base text-on-surface"></label><div data-gift-options class="hidden"><label class="block text-xs font-label text-on-surface-variant">{{ __t('Dropdown অপশন (প্রতি লাইনে একটি)') }}<textarea name="custom_fields[__I__][options]" rows="3" class="mt-1 w-full rounded-lg border border-outline-variant bg-surface-container-lowest px-3 py-2 text-base text-on-surface"></textarea></label></div><div class="flex flex-wrap items-center justify-between gap-3 border-t border-outline-variant/60 pt-3"><div class="flex flex-wrap gap-x-5"><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="custom_fields[__I__][enabled]" value="1" checked class="h-4 w-4 accent-primary">{{ __t('চালু') }}</label><label class="inline-flex min-h-10 cursor-pointer items-center gap-2 text-sm"><input type="checkbox" name="custom_fields[__I__][required]" value="1" class="h-4 w-4 accent-primary">{{ __t('বাধ্যতামূলক') }}</label></div><button type="button" data-gift-remove class="min-h-10 rounded-lg px-3 text-sm font-label text-error hover:bg-error-container/30">{{ __t('এই ফিল্ড মুছুন') }}</button></div></div></details></template>

    <div class="sticky bottom-2 z-10 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-outline-variant bg-surface-container-lowest/95 p-3 shadow-lg backdrop-blur sm:px-5">
      <p class="hidden text-xs text-on-surface-variant sm:block">{{ __t('সংরক্ষণ করলে নতুন সেটিংস উপহার ফর্মে প্রয়োগ হবে।') }}</p>
      <button type="submit" class="inline-flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-primary px-6 font-label text-label-lg text-on-primary hover:bg-primary-hover sm:ml-auto sm:w-auto"><span class="material-symbols-outlined" aria-hidden="true">save</span>{{ __t('সব পরিবর্তন সংরক্ষণ') }}</button>
    </div>
  </form>
</div>
<script>(()=>{const list=document.getElementById('gift-fields'),tpl=document.getElementById('gift-template'),empty=document.getElementById('gift-empty'),add=document.getElementById('gift-add');if(!list||!tpl||!add)return;let n={{ count($customFields)?max(array_keys($customFields))+1:0 }};const refresh=()=>{if(empty)empty.hidden=list.children.length>0};add.addEventListener('click',()=>{if(list.children.length>=30){alert(@json(__t('সর্বোচ্চ ৩০টি নিজস্ব ফিল্ড যোগ করা যাবে।')));return}const w=document.createElement('div');w.innerHTML=tpl.innerHTML.replaceAll('__I__',String(n++));const card=w.firstElementChild;list.append(card);refresh();card.querySelector('[data-gift-label]')?.focus()});list.addEventListener('click',e=>{if(e.target.closest('[data-gift-remove]')){e.target.closest('[data-gift-field]').remove();refresh()}});list.addEventListener('input',e=>{if(e.target.matches('[data-gift-label]')){const title=e.target.closest('[data-gift-field]')?.querySelector('[data-gift-title]');if(title)title.textContent=e.target.value||@json(__t('নতুন ফিল্ড'))}});list.addEventListener('change',e=>{if(e.target.matches('[data-gift-type]'))e.target.closest('[data-gift-field]').querySelector('[data-gift-options]').classList.toggle('hidden',e.target.value!=='select')});refresh()})();</script>
@endsection
