@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-wrap items-center justify-between gap-3">
      <div>
        <p class="font-label text-label-md text-on-surface-variant">বর্তমান অবস্থা</p>
        <x-status-chip :tone="$listing->status === 'approved' ? 'success' : 'warning'">{{ $listing->statusLabel() }}</x-status-chip>
      </div>
      <a href="{{ route('listings.show', $listing) }}" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
        পাবলিক পেজ <span class="material-symbols-outlined">open_in_new</span>
      </a>
    </div>

    <form method="POST" action="{{ route('listings.update', $listing) }}" enctype="multipart/form-data" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf @method('PUT')
      <x-form.field name="title" label="উপহারের নাম" required :value="$listing->title" />
      <x-form.field name="description" label="বিবরণ" type="textarea" required :rows="5" :value="$listing->description" />

      @if (! empty($listing->photos))
        <div class="flex flex-wrap gap-2">
          @foreach ($listing->photos as $photo)
            <img src="{{ asset('storage/'.$photo) }}" alt="বর্তমান ছবি" class="w-20 h-20 rounded-lg object-cover border border-outline-variant">
          @endforeach
        </div>
      @endif
      <div class="space-y-2">
        <label for="photos" class="block font-label text-label-md text-on-surface">নতুন ছবি যোগ করুন</label>
        <input id="photos" name="photos[]" type="file" accept="image/png,image/jpeg,image/webp" multiple
               class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
      </div>

      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="category_id" label="বিভাগ" type="select" required>
          @foreach ($categories as $c)<option value="{{ $c->id }}" @selected($listing->category_id === $c->id)>{{ $c->name_bn }}</option>@endforeach
        </x-form.field>
        <x-form.field name="condition" label="অবস্থা" type="select" required>
          @foreach (\App\Models\Listing::CONDITIONS as $k => $v)<option value="{{ $k }}" @selected($listing->condition === $k)>{{ $v }}</option>@endforeach
        </x-form.field>
      </div>
      <div class="grid sm:grid-cols-2 gap-4">
        <x-form.field name="handover_mode" label="হস্তান্তর পদ্ধতি" type="select" required>
          @foreach (\App\Models\Listing::HANDOVER_MODES as $k => $v)<option value="{{ $k }}" @selected($listing->handover_mode === $k)>{{ $v }}</option>@endforeach
        </x-form.field>
        <x-form.field name="district_id" label="জেলা" type="select">
          <option value="">নির্বাচন করুন</option>
          @foreach ($districts as $d)<option value="{{ $d->id }}" @selected($listing->district_id === $d->id)>{{ $d->name_bn }}</option>@endforeach
        </x-form.field>
      </div>
      <x-form.field name="preferred_hub_id" label="পছন্দের সেফ হাব" type="select">
        <option value="">যেকোনো নিকটস্থ হাব</option>
        @foreach ($hubs as $h)<option value="{{ $h->id }}" @selected($listing->preferred_hub_id === $h->id)>{{ $h->name_bn }}</option>@endforeach
      </x-form.field>
      <x-form.field name="address_note" label="অতিরিক্ত নির্দেশনা" :value="$listing->address_note" />

      <div class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">save</span> পরিবর্তন সংরক্ষণ
        </button>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">বাতিল</a>
      </div>
    </form>

    <form method="POST" action="{{ route('listings.destroy', $listing) }}" onsubmit="return confirm('তালিকাটি প্রত্যাহার করতে চান?')"
          class="bg-error-container/30 border border-error/30 rounded-xl p-5 flex flex-wrap items-center justify-between gap-3">
      @csrf @method('DELETE')
      <p class="font-body text-body-sm text-on-error-container">তালিকাটি প্রকাশ্য থেকে সরিয়ে নিতে চাইলে প্রত্যাহার করুন।</p>
      <button type="submit" class="inline-flex items-center gap-2 bg-error text-on-error rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">remove_circle</span> তালিকা প্রত্যাহার
      </button>
    </form>
  </div>
@endsection
