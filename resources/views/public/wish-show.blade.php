@extends('layouts.public')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="{{ __t('ব্রেডক্রাম্ব') }}">
      <a href="{{ route('wishes.index') }}" class="hover:text-primary">{{ __t('উইশলিস্ট') }}</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ content_t($wish->title) }}</span>
    </nav>

    <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 sm:p-8 space-y-5">
      <div class="flex flex-wrap items-center gap-2">
        <x-status-chip tone="warning" icon="bolt">{{ $wish->urgencyLabel() }}</x-status-chip>
        <x-status-chip tone="neutral" icon="category">{{ place($wish->category, 'সাধারণ') }}</x-status-chip>
        <x-status-chip tone="success" icon="schedule">{{ __t(\App\Models\Wish::STATUSES[$wish->status] ?? $wish->status) }}</x-status-chip>
      </div>

      <h1 class="font-headline text-headline-lg text-on-surface">{{ content_t($wish->title) }}</h1>

      {{-- v18 — চাওয়ার ছবি (থাকলে) --}}
      @if (! empty($wish->photos))
        <div class="grid {{ count($wish->photos) > 1 ? 'sm:grid-cols-3' : '' }} gap-3">
          @foreach (array_slice($wish->photos, 0, 3) as $photo)
            <a href="{{ url('storage/' . $photo) }}" target="_blank" rel="noopener"
               class="block aspect-[4/3] rounded-xl overflow-hidden border border-outline-variant bg-surface-container">
              <img src="{{ url('storage/' . $photo) }}" alt="{{ content_t($wish->title) }}" class="w-full h-full object-cover" loading="lazy">
            </a>
          @endforeach
        </div>
      @endif

      <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line">{{ content_t($wish->story) }}</p>

      <div class="grid sm:grid-cols-3 gap-4 pt-4 border-t border-outline-variant font-body text-body-sm">
        <div><dt class="text-on-surface-variant">{{ __t('অনুরোধকারী') }}</dt><dd class="text-on-surface font-medium">{{ $wish->displayName() }}</dd></div>
        <div><dt class="text-on-surface-variant">{{ __t('এলাকা') }}</dt><dd class="text-on-surface font-medium">{{ place($wish->district, 'ঢাকা') }}</dd></div>
        <div><dt class="text-on-surface-variant">{{ __t('প্রকাশিত') }}</dt><dd class="text-on-surface font-medium">{{ $wish->created_at->isoFormat('D MMMM YYYY') }}</dd></div>
      </div>
    </article>

    @auth
      @if (auth()->id() !== $wish->requester_id)
        <form method="POST" action="{{ route('wishes.offer', $wish) }}" class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-4">
          @csrf
          <h2 class="font-headline text-title-md text-on-surface">{{ __t('সহায়তার প্রস্তাব পাঠান') }}</h2>
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনার পরিচয় সরাসরি প্রকাশ হবে না — মধ্যস্থতাকারী সমন্বয় করবেন।') }}</p>
          <x-form.field name="message" label="{{ __t('সংক্ষিপ্ত বার্তা') }}" type="textarea" required :rows="3"
                        placeholder="{{ __t('আমি এই চাওয়াটি পূরণ করতে চাই…') }}" />
          <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">send</span> {{ __t('প্রস্তাব পাঠান') }}
          </button>
        </form>
      @endif
    @else
      <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 flex flex-wrap items-center justify-between gap-3">
        <p class="font-body text-body-md text-on-surface">{{ __t('সহায়তার প্রস্তাব পাঠাতে লগইন করুন।') }}</p>
        <a href="{{ route('login') }}" data-guest-open="" class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">login</span> {{ __t('প্রবেশ করুন') }}
        </a>
      </div>
    @endauth
  </div>
@endsection
