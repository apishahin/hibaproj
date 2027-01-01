@extends('layouts.admin')

@section('content')
  <div class="space-y-5">

    {{-- সারসংক্ষেপ --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 grid md:grid-cols-[180px_1fr] gap-5">
      <div class="rounded-xl overflow-hidden bg-surface-container-high h-40 md:h-full">
        <x-gift-media :listing="$listing" class="w-full h-full" />
      </div>
      <div class="space-y-2 min-w-0">
        <div class="flex flex-wrap items-center gap-2">
          <h2 class="font-headline text-title-md text-on-surface">{{ content_t($listing->title) }}</h2>
          <p class="text-sm text-on-surface-variant">{{ __t('পরিমাণ') }}: {{ \App\Support\Locale::number($listing->quantity_total) }} {{ $listing->quantity_unit }} · {{ __t('অবশিষ্ট') }} {{ \App\Support\Locale::number($listing->quantity_available) }} @if($listing->allow_partial) · {{ __t('ভাগ করা যাবে') }}@endif</p>
          <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2.5 py-0.5 font-label text-label-sm">{{ $listing->statusLabel() }}</span>
          @if ($listing->is_featured)<span class="rounded-full bg-tertiary-container text-on-tertiary-container px-2.5 py-0.5 font-label text-label-sm">{{ __t('নির্বাচিত') }}</span>@endif
        </div>
        <p class="font-body text-body-md text-on-surface whitespace-pre-line">{{ content_t($listing->description) }}</p>
        <dl class="grid sm:grid-cols-2 gap-3 font-body text-body-sm pt-2">
          <div><dt class="text-on-surface-variant">{{ __t('দাতা') }}</dt><dd class="text-on-surface">{{ $listing->donor?->name }} • {{ $listing->donor?->phone ?? $listing->donor?->email }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('ক্যাটাগরি') }}</dt><dd class="text-on-surface">{{ place($listing->category) }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('অবস্থা') }}</dt><dd class="text-on-surface">{{ $listing->conditionLabel() }}</dd></div>
          <div><dt class="text-on-surface-variant">{{ __t('হস্তান্তর') }}</dt><dd class="text-on-surface">{{ place($listing->hub) }}</dd></div>
        </dl>
        @if ($listing->review_note)
          <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-3 font-body text-body-sm text-on-surface">
            <strong class="font-label">{{ __t('সর্বশেষ নোট') }}</strong> {{ $listing->review_note }}
          </div>
        @endif
      </div>
    </section>

    <div class="grid lg:grid-cols-2 gap-5">

      {{-- সিদ্ধান্ত --}}
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
        <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">gavel</span> {{ __t('সিদ্ধান্ত') }}
        </h3>

        <form method="POST" action="{{ route('admin.review.approve', $listing) }}" class="space-y-2">
          @csrf
          <x-form.field name="note" label="{{ __t('নোট (ঐচ্ছিক)') }}" />
          <button class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">check_circle</span> {{ __t('অনুমোদন করুন') }}
          </button>
        </form>

        <form method="POST" action="{{ route('admin.review.changes', $listing) }}" class="space-y-2 pt-2 border-t border-outline-variant">
          @csrf
          <x-form.field name="note" label="{{ __t('কী সংশোধন দরকার?') }}" :required="true" hint="{{ __t('দাতা এই নোটটি দেখবেন ও ঠিক করে আবার জমা দেবেন') }}" />
          <button class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">edit_note</span> {{ __t('সংশোধনের অনুরোধ') }}
          </button>
        </form>

        <form method="POST" action="{{ route('admin.review.reject', $listing) }}" class="space-y-2 pt-2 border-t border-outline-variant">
          @csrf
          <x-form.field name="note" label="{{ __t('প্রত্যাখ্যানের কারণ') }}" :required="true" />
          <button class="w-full inline-flex items-center justify-center gap-2 bg-error text-on-error rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">cancel</span> {{ __t('প্রত্যাখ্যান করুন') }}
          </button>
        </form>

        <form method="POST" action="{{ route('admin.review.featured', $listing) }}" class="pt-2 border-t border-outline-variant">
          @csrf
          <button class="w-full inline-flex items-center justify-center gap-2 bg-tertiary-container text-on-tertiary-container rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">star</span> {{ $listing->is_featured ? 'নির্বাচিত থেকে সরান' : 'নির্বাচিত উপহার করুন' }}
          </button>
        </form>
      </section>

      {{-- সম্পাদনা (সংশোধন) — role-এর listings.edit permission লাগবে --}}
      @can('listings.edit')
      <form method="POST" action="{{ route('admin.review.destroy', $listing) }}" onsubmit="return confirm('{{ __t('এই উপহার তালিকা স্থায়ীভাবে মুছে ফেলবেন?') }}')" class="flex justify-end" style="height:fit-content;align-self:start;justify-self:end">
        @csrf @method('DELETE')<button class="rounded-lg border border-error px-4 py-2 text-error">{{ __t('তালিকা মুছুন') }}</button>
      </form>
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
        <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">edit</span> {{ __t('তথ্য সংশোধন') }}
        </h3>
        <form method="POST" action="{{ route('admin.review.update', $listing) }}" class="space-y-3">
          @csrf
          <x-form.field name="title" label="{{ __t('শিরোনাম') }}" :value="$listing->title" required />
          <label class="grid gap-1 font-label text-label-sm">{{ __t('URL slug') }}
            <input name="slug" maxlength="180" value="{{ $listing->slug }}" @if($listing->status === 'approved') readonly @endif class="min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 {{ $listing->status === 'approved' ? 'opacity-70' : '' }}">
            <span class="font-body text-xs text-on-surface-variant">{{ $listing->status === 'approved' ? __t('প্রকাশিত গিফটের URL অপরিবর্তিত রাখা হয়েছে।') : __t('খালি রাখলে শিরোনাম থেকে স্বয়ংক্রিয়ভাবে তৈরি হবে। বাংলা বা ইংরেজি শব্দ ও হাইফেন ব্যবহার করুন।') }}</span>
          </label>
          <x-form.field name="description" label="{{ __t('বর্ণনা') }}" type="textarea" :value="$listing->description" rows="5" required />
          <div class="grid grid-cols-2 gap-3">
            <label class="grid gap-1 font-label text-label-sm">{{ __t('পরিমাণ') }}<input name="quantity" type="number" min="0.001" max="999999999.999" step="0.001" value="{{ $listing->quantity_total }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">{{ __t('একক') }}<select name="quantity_unit" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2">@foreach($quantityUnits as $unit)<option value="{{ $unit }}" @selected($listing->quantity_unit === $unit)>{{ $unit }}</option>@endforeach</select></label>
          </div>
          <input type="hidden" name="allow_partial" value="0">
          <label class="inline-flex min-h-10 items-center gap-2 text-sm"><input type="checkbox" name="allow_partial" value="1" @checked($listing->allow_partial) class="h-4 w-4 accent-primary">{{ __t('ভাগ করে দেওয়া যাবে') }}</label>
          <div class="grid grid-cols-2 gap-3">
            <x-form.field name="category_id" label="{{ __t('ক্যাটাগরি') }}" type="select" required>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected($listing->category_id === $cat->id)>{{ place($cat) }}</option>
              @endforeach
            </x-form.field>
            <x-form.field name="condition" label="{{ __t('অবস্থা') }}" type="select" required>
              @foreach (\App\Support\GiftListingForm::conditionOptions() as $key => $option)
                @if($option['enabled'] || $listing->condition === $key)<option value="{{ $key }}" @selected($listing->condition === $key)>{{ $option['label'] }}</option>@endif
              @endforeach
            </x-form.field>
          </div>
          <x-form.field name="preferred_hub_id" label="{{ __t('সেফ হাব') }}" type="select">
            <option value="">{{ __t('নির্ধারিত নয়') }}</option>
            @foreach ($hubs as $hub)
              <option value="{{ $hub->id }}" @selected($listing->preferred_hub_id === $hub->id)>{{ place($hub) }}</option>
            @endforeach
          </x-form.field>
          <x-form.field name="note" label="{{ __t('সম্পাদনার কারণ (দাতাকে জানানো হবে)') }}" />
          <button class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined text-[18px]">save</span> {{ __t('সংশোধন সংরক্ষণ') }}
          </button>
        </form>
      </section>
      @else
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই তালিকা সম্পাদনা করতে আপনার ভূমিকায় listings.edit অনুমতি লাগবে।') }}</p>
      @endcan
    </div>

    {{-- ইতিহাস --}}
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h3 class="font-headline text-title-sm text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">history</span> {{ __t('পর্যালোচনার ইতিহাস') }}
      </h3>
      <ol class="space-y-3">
        @forelse ($history as $review)
          <li class="flex gap-3 font-body text-body-sm">
            <span class="material-symbols-outlined text-primary text-[18px]">circle</span>
            <div>
              <p class="text-on-surface"><strong class="font-label">{{ $review->actionLabel() }}</strong> — {{ $review->reviewer?->name ?? 'সিস্টেম' }} • {{ $review->created_at->isoFormat('D MMM YYYY, HH:mm') }}</p>
              @if ($review->note)<p class="text-on-surface-variant">{{ content_t($review->note) }}</p>@endif
              @if ($review->changes)
                <ul class="text-on-surface-variant list-disc pl-4">
                  @foreach ($review->changes as $field => $change)
                    <li>{{ $field }}: {{ is_array($change) ? ($change['from'] ?? '—').' → '.($change['to'] ?? '—') : $change }}</li>
                  @endforeach
                </ul>
              @endif
            </div>
          </li>
        @empty
          <li class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো সিদ্ধান্ত নেওয়া হয়নি।') }}</li>
        @endforelse
      </ol>
    </section>
  </div>
@endsection
