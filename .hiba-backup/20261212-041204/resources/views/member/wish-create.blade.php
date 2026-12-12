@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-5 space-y-2">
      <h2 class="font-headline text-title-md text-on-primary-fixed inline-flex items-center gap-2">
        <span class="material-symbols-outlined">shield_person</span> মর্যাদাপূর্ণ চাওয়া
      </h2>
      <p class="font-body text-body-sm text-on-primary-fixed">
        আপনার পূর্ণ নাম, ফোন নম্বর ও সঠিক ঠিকানা সম্পূর্ণ গোপন থাকবে। সহায়তা করবেন শুধু যাচাইকৃত প্রতিবেশী, মধ্যস্থতাকারীর মাধ্যমে।
      </p>
    </div>

    <form method="POST" action="{{ route('wishes.store') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <x-form.field name="title" label="কী প্রয়োজন?" required placeholder="যেমন: বয়স্ক মায়ের জন্য ভাঁজযোগ্য হুইলচেয়ার" />
      <x-form.field name="story" label="পরিস্থিতি সংক্ষেপে" type="textarea" required :rows="5"
                    placeholder="কেন এই জিনিসটি প্রয়োজন, কতদিনের জন্য — সম্মানের সাথে লিখুন।" />
      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="বিভাগ" type="select">
          <option value="">নির্বাচন করুন</option>
          @foreach ($categories as $c)<option value="{{ $c->id }}">{{ $c->name_bn }}</option>@endforeach
        </x-form.field>
        <x-form.field name="urgency" label="জরুরি মাত্রা" type="select" required>
          @foreach (\App\Models\Wish::URGENCIES as $k => $v)<option value="{{ $k }}" @selected(old('urgency') === $k)>{{ $v }}</option>@endforeach
        </x-form.field>
      </div>
      <x-form.field name="district_id" label="জেলা" type="select">
        <option value="">নির্বাচন করুন</option>
        @foreach ($districts as $d)<option value="{{ $d->id }}">{{ $d->name_bn }}</option>@endforeach
      </x-form.field>
      <label class="flex items-start gap-2 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="is_anonymous" value="1" checked class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        <span>আমার পরিচয় গোপন রাখুন (সুপারিশকৃত)</span>
      </label>
      <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">চাওয়া প্রকাশ করুন</button>
    </form>
  </div>
@endsection
