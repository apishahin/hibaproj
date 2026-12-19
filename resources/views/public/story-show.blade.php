@extends('layouts.public')

@section('content')
  <article class="max-w-3xl mx-auto px-4 sm:px-6 py-8 sm:py-12">
    <a href="{{ route('stories.index') }}" class="inline-flex items-center gap-2 text-primary font-label text-label-md hover:underline mb-6">
      <span class="material-symbols-outlined">arrow_back</span>{{ __t('সব গল্পে ফিরুন') }}
    </a>
    <div class="bg-surface-container-lowest border border-outline-variant rounded-2xl p-6 sm:p-10 space-y-6">
      <div class="flex items-center justify-between gap-4">
        <span class="material-symbols-outlined text-primary text-3xl">format_quote</span>
        <span class="font-body text-body-sm text-on-surface-variant">{{ place($story->category, __t('গল্প')) }}</span>
      </div>
      @if ($story->title)
        <h1 class="font-headline text-headline-md sm:text-headline-lg text-on-surface">{{ content_t($story->title) }}</h1>
      @endif
      <div class="font-body text-body-lg text-on-surface leading-8 whitespace-pre-line">{{ content_t($story->body) }}</div>
      <div class="pt-5 border-t border-outline-variant flex flex-wrap items-center justify-between gap-4">
        <span class="inline-flex items-center gap-2 font-body text-body-md text-on-surface-variant">
          <span class="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed inline-flex items-center justify-center font-label">{{ mb_substr($story->displayAuthor(), 0, 1) }}</span>
          {{ $story->displayAuthor() }}
        </span>
        <div class="flex items-center gap-3">
          <span class="inline-flex items-center gap-1 tabular-nums text-on-surface-variant"><span class="material-symbols-outlined">favorite</span>{{ $story->likes_count }}</span>
          @auth
            <form method="POST" action="{{ route('stories.love', $story) }}">
              @csrf
              <input type="hidden" name="return_to" value="show">
              <button type="submit" class="inline-flex items-center gap-2 rounded-xl px-4 py-2 font-label text-label-md {{ $isLoved ? 'bg-primary text-on-primary' : 'bg-primary-fixed text-on-primary-fixed' }}">
                <span class="material-symbols-outlined">{{ $isLoved ? 'favorite' : 'favorite_border' }}</span>{{ $isLoved ? __t('ভালোবাসা দিয়েছেন') : __t('ভালোবাসা দিন') }}
              </button>
            </form>
          @else
            <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-xl bg-primary-fixed text-on-primary-fixed px-4 py-2 font-label text-label-md"><span class="material-symbols-outlined">favorite_border</span>{{ __t('ভালোবাসা দিন') }}</a>
          @endauth
        </div>
      </div>
    </div>
  </article>
@endsection
