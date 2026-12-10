@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">lightbulb</span>
      <p class="font-body text-body-sm text-on-primary-fixed">যে জিনিস আপনার ঘরে অব্যবহৃত, সেটি কারো জীবনে নতুন হতে পারে। সঠিক তথ্য দিলে হস্তান্তর দ্রুত হয়।</p>
    </div>

    <div class="flex items-center gap-2 font-label text-label-md">
      <span class="w-7 h-7 rounded-full bg-primary text-on-primary inline-flex items-center justify-center tabular-nums">১</span>
      <span class="text-on-surface">তথ্য দিন</span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant">২ যাচাই</span>
      <span class="flex-1 h-px bg-outline-variant"></span>
      <span class="text-on-surface-variant">৩ প্রকাশ</span>
    </div>

    <form method="POST" action="{{ route('listings.store') }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="title" label="উপহারের নাম" required placeholder="যেমন: কাঠের পড়ার টেবিল ও চেয়ার" />
      <x-form.field name="description" label="বিবরণ" type="textarea" required :rows="5"
                    placeholder="অবস্থা, ব্যবহারের সময়, কোনো মেরামতের প্রয়োজন আছে কি না — বিস্তারিত লিখুন।" />

      <div class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">ছবি (সর্বোচ্চ ৪টি, প্রতিটি ৩MB)</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md file:mr-3 file:rounded-lg file:border-0 file:bg-surface-container file:px-3 file:py-1.5 file:font-label file:text-label-md">
        <p class="font-body text-body-sm text-on-surface-variant">পরিষ্কার আলোয় তোলা ছবি দিলে তালিকা দ্রুত অনুমোদিত হয়। ছবি না দিলেও তালিকা জমা দেওয়া যাবে।</p>
        @error('photos.*')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="বিভাগ" type="select" required>
          <option value="">নির্বাচন করুন</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id') == $c->id)>{{ $c->name_bn }}</option>@endforeach
        </x-form.field>
        <x-form.field name="condition" label="অবস্থা" type="select" required>
          @foreach (\App\Models\Listing::CONDITIONS as $k => $v)<option value="{{ $k }}" @selected(old('condition') === $k)>{{ $v }}</option>@endforeach
        </x-form.field>
      </div>

      <fieldset class="space-y-2">
        <legend class="font-label text-label-md text-on-surface">হস্তান্তর পদ্ধতি <span class="text-error">*</span></legend>
        @foreach (\App\Models\Listing::HANDOVER_MODES as $k => $v)
          <label class="flex items-start gap-3 border border-outline-variant rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed">
            <input type="radio" name="handover_mode" value="{{ $k }}" @checked(old('handover_mode', 'safe_hub') === $k) class="mt-1 w-4 h-4 text-primary">
            <span class="space-y-0.5">
              <span class="block font-label text-label-lg text-on-surface">{{ $v }}</span>
              <span class="block font-body text-body-sm text-on-surface-variant">
                {{ $k === 'safe_hub' ? 'সবচেয়ে নিরাপদ — মধ্যস্থতাকারীর উপস্থিতি ও PIN যাচাই।' : ($k === 'public_landmark' ? 'জনবহুল পরিচিত স্থানে সরাসরি।' : 'কুরিয়ার/ডেলিভারিতে পাঠানো।') }}
              </span>
            </span>
          </label>
        @endforeach
      </fieldset>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="district_id" label="জেলা" type="select">
          <option value="">নির্বাচন করুন</option>
          @foreach ($districts as $d)<option value="{{ $d->id }}" @selected(old('district_id') == $d->id)>{{ $d->name_bn }}</option>@endforeach
        </x-form.field>
        <x-form.field name="preferred_hub_id" label="পছন্দের সেফ হাব" type="select">
          <option value="">যেকোনো নিকটস্থ হাব</option>
          @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected(old('preferred_hub_id') == $h->id)>{{ $h->name_bn }}</option>@endforeach
        </x-form.field>
      </div>

      <x-form.field name="address_note" label="অতিরিক্ত নির্দেশনা (ঐচ্ছিক)" placeholder="যেমন: ধানমন্ডি লেকের পাশে" />

      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">তালিকা জমা দিন</button>
    </form>
  </div>
@endsection
