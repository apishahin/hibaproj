@extends('layouts.member')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-8">

    {{-- স্বাগতম + কার্মা --}}
    <section class="bg-primary text-on-primary rounded-xl p-6 sm:p-8 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
      <div class="space-y-2">
        <p class="font-label text-label-md text-on-primary-container">{{ __t('আসসালামু আলাইকুম') }}</p>
        <h1 class="font-headline text-headline-lg">{{ auth()->user()->name }}</h1>
        <p class="font-body text-body-sm text-on-primary-container">
          {{ auth()->user()->trustLabel() }} {{ __t('• কার্মা') }} {{ auth()->user()->karma_points }} {{ __t('পয়েন্ট •') }} {{ auth()->user()->district->name_bn ?? 'এলাকা নির্ধারিত হয়নি' }}
        </p>
      </div>
      <div class="flex flex-wrap gap-2">
        <a href="{{ route('listings.create') }}" class="inline-flex items-center gap-2 bg-surface-container-lowest text-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">add_circle</span> {{ __t('উপহার দিন') }}
        </a>
        <a href="{{ route('wishes.create') }}" class="inline-flex items-center gap-2 bg-primary-container text-on-primary-container rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">edit_note</span> {{ __t('চাওয়া জানান') }}
        </a>
        @if (setting_bool('features.stories', true))
          <a href="{{ route('stories.create') }}" class="inline-flex items-center gap-2 bg-secondary-container text-on-secondary-container rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">volunteer_activism</span> {{ __t('কৃতজ্ঞতার গল্প লিখুন') }}
          </a>
        @endif

      </div>
    </section>

    {{-- v17 — OTP/Google দিয়ে এসেছেন, পাসওয়ার্ড নেই: এক অনুরোধে সেট করে নিন --}}
    @if (auth()->user()->needsPassword())
      <section class="rounded-xl border border-secondary/30 bg-secondary-container/25 p-4 flex flex-wrap items-center gap-3">
        <span class="material-symbols-outlined text-secondary">lock_open</span>
        <p class="font-body text-body-sm text-on-surface flex-1 min-w-0">
          {{ __t('আপনি OTP বা Google দিয়ে ঢুকেছেন — এখনো কোনো পাসওয়ার্ড নেই। চাইলে একটি সেট করে রাখুন, তাহলে ইমেইল/মোবাইল ও পাসওয়ার্ড দিয়েও লগইন করতে পারবেন।') }}
        </p>
        <a href="{{ route('settings.profile') }}" class="inline-flex items-center gap-1.5 rounded-xl bg-secondary text-on-secondary px-4 py-2 font-label text-label-md">
          <span class="material-symbols-outlined text-[18px]">key</span> {{ __t('পাসওয়ার্ড সেট করুন') }}
        </a>
      </section>
    @endif

    {{-- স্ট্যাট --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
      @foreach ([
        ['card_giftcard', __t('আমার উপহার'), $stats['listings']],
        ['redeem', __t('হস্তান্তর সম্পন্ন'), $stats['handedOver']],
        ['handshake', __t('চলমান হস্তান্তর'), $stats['handovers']],
        ['stars', __t('কার্মা পয়েন্ট'), $stats['karma']],
      ] as [$icon, $label, $value])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ number_format($value) }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </div>
      @endforeach
    </section>

    {{-- চলমান হস্তান্তর --}}
    <section class="space-y-4">
      <x-section-heading title="{{ __t('চলমান হস্তান্তর') }}" subtitle="Active handovers" :link="route('handovers.index')" link-label="{{ __t('সব দেখুন') }}" />
      @forelse ($activeHandovers as $handover)
        <a href="{{ route('handovers.show', $handover) }}" class="block bg-surface-container-lowest border border-outline-variant rounded-xl p-5 hover:bg-surface-container transition-colors">
          <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="space-y-1">
              <p class="font-headline text-title-md text-on-surface">{{ content_t($handover->listing->title ?? $handover->wish->title ?? 'উপহার') }}</p>
              <p class="font-body text-body-sm text-on-surface-variant">
                {{ place($handover->hub, 'সেফ হাব নির্ধারিত হয়নি') }} {{ __t('• রেফারেন্স') }} {{ $handover->reference_code }}
              </p>
            </div>
            <div class="flex items-center gap-2">
              <x-status-chip tone="warning" icon="schedule">{{ $handover->scheduled_at?->isoFormat('D MMM, h:mm A') ?? __t('সময় নির্ধারিত হয়নি') }}</x-status-chip>
              <x-status-chip :tone="$handover->status === 'scheduled' ? 'success' : 'neutral'">{{ $handover->statusLabel() }}</x-status-chip>
            </div>
          </div>
        </a>
      @empty
        <x-empty-state icon="handshake" title="{{ __t('এখন কোনো চলমান হস্তান্তর নেই') }}"
                       body="উপহার দিন অথবা উইশলিস্ট থেকে কাউকে সহায়তা করুন — শুরু হয়ে যাবে।"
                       :action="route('listings.explore')" action-label="{{ __t('উপহার খুঁজুন') }}" />
      @endforelse
    </section>

    {{-- আমার তালিকা --}}
    <section class="space-y-4">
      <x-section-heading title="{{ __t('আমার উপহার তালিকা') }}" subtitle="My listings" :link="route('listings.create')" link-label="{{ __t('নতুন যোগ করুন') }}" />
      @if ($myListings->isEmpty())
        <x-empty-state icon="card_giftcard" title="{{ __t('এখনো কোনো তালিকা নেই') }}" body="প্রথম উপহারটি যোগ করতে এক মিনিটও লাগবে না।"
                       :action="route('listings.create')" action-label="{{ __t('উপহার দিন') }}" />
      @else
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
          @foreach ($myListings as $listing)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
              <div class="flex items-center justify-between gap-2">
                <x-status-chip :tone="$listing->status === 'approved' ? 'success' : ($listing->status === 'pending' ? 'warning' : 'neutral')">
                  {{ $listing->statusLabel() }}
                </x-status-chip>
                <span class="font-body text-body-sm text-on-surface-variant">{{ $listing->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
              </div>
              <h3 class="font-headline text-title-md text-on-surface">{{ content_t($listing->title) }}</h3>
              <p class="font-body text-body-sm text-on-surface-variant">{{ place($listing->category, '') }}</p>
              @if (in_array($listing->status, ['changes_requested', 'rejected'], true) && filled($listing->review_note))
                <div class="rounded-lg border border-secondary/30 bg-secondary-container/30 px-3 py-2 font-body text-body-sm text-on-surface">
                  <span class="font-label">{{ $listing->status === 'changes_requested' ? __t('মডারেটরের সংশোধনী') : __t('প্রত্যাখ্যানের কারণ') }}:</span>
                  {{ $listing->review_note }}
                </div>
              @endif
              <div class="flex flex-wrap gap-2 pt-1">
                <a href="{{ route('listings.edit', $listing) }}" class="flex-1 inline-flex items-center justify-center gap-1 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[16px]">edit</span>
                  {{ in_array($listing->status, ['changes_requested', 'rejected'], true) ? __t('সংশোধন করুন') : __t('সম্পাদনা') }}
                </a>
                <a href="{{ route('listings.show', $listing) }}" class="flex-1 inline-flex items-center justify-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-2 font-label text-label-md">
                  <span class="material-symbols-outlined text-[16px]">visibility</span> {{ __t('দেখুন') }}
                </a>
                @if ($listing->status === 'approved')
                  <form method="POST" action="{{ route('listings.withdraw', $listing) }}" onsubmit="return confirm('{{ __t('উপহারটি প্রকাশ্য তালিকা থেকে সরাতে চান?') }}')" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-lg border border-error/40 px-3 py-2 font-label text-label-md text-error hover:bg-error-container/40">
                      <span class="material-symbols-outlined text-[16px]">visibility_off</span> {{ __t('তালিকা সরান') }}
                    </button>
                  </form>
                @elseif ($listing->status === 'withdrawn')
                  <form method="POST" action="{{ route('listings.publish', $listing) }}" onsubmit="return confirm('{{ __t('তালিকাটি আবার জমা দিতে চান?') }}')" class="flex-1">
                    @csrf
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-1 rounded-lg bg-secondary-container px-3 py-2 font-label text-label-md text-on-secondary-container hover:bg-secondary-container/80">
                      <span class="material-symbols-outlined text-[16px]">{{ setting_bool('listings.auto_approve') ? 'publish' : 'send' }}</span>
                      {{ setting_bool('listings.auto_approve') ? __t('আবার প্রকাশ করুন') : __t('আবার জমা দিন') }}
                    </button>
                  </form>
                @endif
              </div>
            </article>
          @endforeach
        </div>
      @endif
    </section>

    {{-- আমার চাওয়া --}}
    @if ($myWishes->isNotEmpty())
      <section class="space-y-4">
        <x-section-heading title="{{ __t('আমার চাওয়া') }}" subtitle="My wishes" :link="route('wishes.index')" link-label="{{ __t('উইশলিস্ট') }}" />
        <div class="space-y-3">
          @foreach ($myWishes as $wish)
            <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
              <a href="{{ route('wishes.show', $wish) }}" class="min-w-0 flex-1 font-body text-body-md text-on-surface hover:text-primary">{{ content_t($wish->title) }}</a>
              <x-status-chip :tone="$wish->status === 'open' ? 'success' : ($wish->status === 'rejected' ? 'danger' : 'warning')">{{ __t(\App\Models\Wish::STATUSES[$wish->status] ?? $wish->status) }}</x-status-chip>
              @if (in_array($wish->status, ['pending', 'open', 'rejected'], true))
                <a href="{{ route('wishes.edit', $wish) }}" class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-sm text-primary"><span class="material-symbols-outlined text-[16px]">edit</span>{{ __t('সম্পাদনা') }}</a>
              @endif
            </div>
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection
