@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface">{{ __t('ডিভাইস ও ডুপ্লিকেট অ্যাকাউন্ট review') }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant mt-1">{{ __t('Browser/PWA token কেবল সম্ভাব্য মিলের সংকেত—এটি physical device-এর প্রমাণ নয়। IP/shared network ব্যবহার হয় না এবং কোনো স্বয়ংক্রিয় ban নেই।') }}</p>
      </div>
      <span class="rounded-full bg-primary-fixed px-3 py-1 font-label text-label-md text-on-primary-fixed">{{ __t('অপেক্ষমাণ') }}: {{ $pendingCount }}</span>
    </div>

    <div class="flex gap-2">
      <a href="{{ route('admin.device-reviews.index', ['status' => 'pending']) }}" class="rounded-lg px-4 py-2 font-label {{ $status === 'pending' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' }}">{{ __t('অপেক্ষমাণ') }}</a>
      <a href="{{ route('admin.device-reviews.index', ['status' => 'resolved']) }}" class="rounded-lg px-4 py-2 font-label {{ $status === 'resolved' ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface' }}">{{ __t('সমাধান করা') }}</a>
    </div>

    @if ($reviews->isEmpty())
      <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-8 text-center font-body text-on-surface-variant">{{ __t('এই তালিকায় কোনো review নেই।') }}</div>
    @else
      <div class="space-y-4">
        @foreach ($reviews as $review)
          <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-6 space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div class="rounded-lg bg-surface-container-low p-4">
                <p class="font-label text-label-sm text-on-surface-variant">{{ __t('আগের account (অক্ষত থাকবে)') }}</p>
                <p class="font-body text-body-md text-on-surface mt-1">{{ $review->existingUser?->name ?? '—' }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $review->existingUser?->email ?? $review->existingUser?->phone ?? '' }}</p>
              </div>
              <div class="rounded-lg bg-secondary-container/40 p-4">
                <p class="font-label text-label-sm text-on-surface-variant">{{ __t('নতুন/সম্ভাব্য duplicate account') }}</p>
                <p class="font-body text-body-md text-on-surface mt-1">{{ $review->duplicateUser?->name ?? '—' }}</p>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $review->duplicateUser?->email ?? $review->duplicateUser?->phone ?? '' }}</p>
              </div>
            </div>
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 font-body text-body-sm text-on-surface-variant">
              <span>{{ __t('শনাক্ত') }}: {{ $review->detected_at?->format('Y-m-d H:i') }}</span>
              <span>{{ __t('উৎস') }}: {{ $review->source }}</span>
              <span>{{ __t('অবস্থা') }}: {{ $review->status }}</span>
              @if ($review->reviewer)<span>{{ __t('পর্যালোচক') }}: {{ $review->reviewer->name }}</span>@endif
            </div>
            @if ($review->status === 'pending')
              <div class="grid grid-cols-1 lg:grid-cols-[1fr_auto_auto] gap-2 items-end">
                <form method="POST" action="{{ route('admin.device-reviews.resolve', $review) }}" class="contents">
                  @csrf
                  <input type="hidden" name="decision" value="false_positive">
                  <input type="text" name="note" maxlength="500" placeholder="{{ __t('নোট (ঐচ্ছিক)') }}" class="min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 font-body text-body-sm">
                  <button type="submit" class="min-h-11 rounded-lg border border-outline px-4 font-label text-label-md text-on-surface">{{ __t('ভুল শনাক্তকরণ—dismiss') }}</button>
                </form>
                <form method="POST" action="{{ route('admin.device-reviews.resolve', $review) }}" class="contents" onsubmit="return confirm('{{ __t('শুধু নতুন account স্থগিত করবেন? আগের account অক্ষত থাকবে।') }}')">
                  @csrf
                  <input type="hidden" name="decision" value="suspend_new_account">
                  <input type="text" name="note" maxlength="500" placeholder="{{ __t('কারণ লিখুন') }}" required class="min-h-11 w-full rounded-lg border border-outline-variant bg-surface px-3 font-body text-body-sm">
                  <button type="submit" class="min-h-11 rounded-lg bg-error px-4 font-label text-label-md text-on-error">{{ __t('নতুন account স্থগিত') }}</button>
                </form>
              </div>
            @else
              <p class="font-body text-body-sm text-on-surface-variant">{{ $review->decision_note }}</p>
            @endif
          </section>
        @endforeach
      </div>
      {{ $reviews->links() }}
    @endif
  </div>
@endsection
