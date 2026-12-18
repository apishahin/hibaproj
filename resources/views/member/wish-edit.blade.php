@extends('layouts.member')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-5">
  <header class="space-y-1">
    <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('উইশলিস্ট সম্পাদনা') }}</h1>
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('তথ্য বদলালে মডারেশন চালু থাকলে আবার যাচাইয়ের জন্য জমা হবে।') }}</p>
  </header>

  @if ($wish->review_note)
    <div class="rounded-xl border border-secondary/30 bg-secondary-container/30 p-4 font-body text-body-sm text-on-surface">
      <strong>{{ __t('মডারেটরের নোট') }}:</strong> {{ content_t($wish->review_note) }}
    </div>
  @endif

  <form method="POST" action="{{ route('wishes.update', $wish) }}" enctype="multipart/form-data" class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6 space-y-5">
    @csrf @method('PUT')
    <x-form.field name="title" label="{{ __t('কী প্রয়োজন?') }}" required :value="$wish->title" />
    <x-form.field name="story" label="{{ __t('পরিস্থিতি সংক্ষেপে') }}" type="textarea" required :rows="5" :value="$wish->story" />

    @if (! empty($wish->photos))
      <div class="space-y-2">
        <p class="font-label text-label-md text-on-surface">{{ __t('বর্তমান ছবি') }}</p>
        <div class="flex flex-wrap gap-2">
          @foreach ($wish->photos as $photo)
            <img src="{{ \App\Support\Media::url($photo) }}" alt="{{ __t('চাওয়ার ছবি') }}" class="h-20 w-20 rounded-lg border border-outline-variant object-cover">
          @endforeach
        </div>
      </div>
    @endif
    <label class="block space-y-1.5">
      <span class="font-label text-label-md text-on-surface">{{ __t('আরও ছবি যোগ করুন (সর্বোচ্চ মোট ৩টি)') }}</span>
      <input name="photos[]" type="file" accept="image/jpeg,image/png,image/webp" multiple
             class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
      <span class="block font-body text-[12px] text-on-surface-variant">{{ __t('আগের ছবি থাকবে; মোট ৩টির বেশি রাখা যাবে না।') }}</span>
    </label>

    <div class="grid sm:grid-cols-2 gap-4">
      <x-form.field name="category_id" label="{{ __t('বিভাগ') }}" type="select">
        <option value="">{{ __t('নির্বাচন করুন') }}</option>
        @foreach ($categories as $category)
          <option value="{{ $category->id }}" @selected($wish->category_id === $category->id)>{{ place($category) }}</option>
        @endforeach
      </x-form.field>
      <x-form.field name="urgency" label="{{ __t('জরুরি মাত্রা') }}" type="select" required>
        @foreach (\App\Models\Wish::URGENCIES as $key => $label)
          <option value="{{ $key }}" @selected($wish->urgency === $key)>{{ __t($label) }}</option>
        @endforeach
      </x-form.field>
    </div>

    <div class="rounded-xl border border-outline-variant bg-surface-container-low/40 p-4">
      <x-location-cascade :value="$wish" />
    </div>

    <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
      <input type="checkbox" name="is_anonymous" value="1" @checked($wish->is_anonymous) class="mt-0.5 h-4 w-4 rounded border-outline text-primary">
      <span>{{ __t('আমার পরিচয় গোপন রাখুন (সুপারিশকৃত)') }}</span>
    </label>

    <div class="flex flex-wrap gap-2">
      <button class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary">
        <span class="material-symbols-outlined">save</span>{{ __t('পরিবর্তন সংরক্ষণ') }}
      </button>
      <a href="{{ route('wishes.show', $wish) }}" class="inline-flex items-center gap-2 rounded-xl border border-outline-variant px-5 py-2.5 font-label text-label-lg text-on-surface">{{ __t('ফিরে যান') }}</a>
    </div>
  </form>
</div>
@endsection
