@extends('layouts.admin')

@section('content')
  <div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('মডারেশন কিউ') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('প্রতিটি উপহার যাচাই করে অনুমোদন, সংশোধন বা প্রত্যাখ্যান করুন।') }}</p>
      </div>
    </div>

    <div class="flex flex-wrap gap-2">
      @foreach (['pending' => __t('অপেক্ষমাণ'), 'changes' => __t('সংশোধন চাওয়া'), 'approved' => __t('অনুমোদিত'), 'rejected' => __t('প্রত্যাখ্যাত'), 'all' => __t('সব')] as $key => $label)
        <a href="{{ route('admin.review.queue', ['tab' => $key]) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border
                  {{ $tab === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          {{ $label }}
          @isset($counts[$key])<span class="rounded-full bg-black/10 px-1.5 text-[11px]">{{ $counts[$key] }}</span>@endisset
        </a>
      @endforeach
    </div>

    <div class="space-y-3">
      @forelse ($listings as $listing)
        <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 flex flex-col lg:flex-row lg:items-center gap-4">
          <div class="w-full lg:w-24 h-24 rounded-xl bg-surface-container-high overflow-hidden shrink-0">
            <x-gift-media :listing="$listing" class="w-full h-full" />
          </div>
          <div class="min-w-0 flex-1 space-y-1">
            <div class="flex flex-wrap items-center gap-2">
              <h3 class="font-headline text-title-sm text-on-surface">{{ content_t($listing->title) }}</h3>
              @if ($listing->is_featured)
                <span class="rounded-full bg-tertiary-container text-on-tertiary-container px-2 py-0.5 font-label text-label-sm">{{ __t('নির্বাচিত') }}</span>
              @endif
              <span class="rounded-full bg-surface-container-high text-on-surface-variant px-2 py-0.5 font-label text-label-sm">{{ $listing->statusLabel() }}</span>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ Str::limit($listing->description, 140) }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ __t('দাতা') }} {{ $listing->donor?->name }} • {{ place($listing->category) }} • {{ place($listing->hub) }}
            </p>
          </div>
          <div class="flex flex-wrap gap-2 shrink-0">
            <a href="{{ route('admin.review.show', $listing) }}"
               class="inline-flex items-center gap-1.5 bg-primary text-on-primary rounded-lg px-4 py-2 font-label text-label-md">
              <span class="material-symbols-outlined text-[18px]">rate_review</span> {{ __t('পর্যালোচনা') }}
            </a>
            <a href="{{ route('listings.show', $listing) }}" target="_blank"
               class="inline-flex items-center gap-1.5 bg-surface-container text-on-surface rounded-lg px-3 py-2 font-label text-label-md">{{ __t('দেখুন') }}</a>
          </div>
        </article>
      @empty
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-10 text-center">
          <span class="material-symbols-outlined text-[40px] text-primary">task_alt</span>
          <p class="font-body text-body-md text-on-surface mt-2">{{ __t('এই তালিকায় কিছু নেই — সব পরিষ্কার!') }}</p>
        </div>
      @endforelse
    </div>

    {{ $listings->links() }}
  </div>
@endsection
