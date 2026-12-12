@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-lg text-on-surface">{{ __t('কৃতজ্ঞতা ও গল্প') }}</h1>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ __t('Gratitude Wall • প্রতিবেশীদের সত্য অভিজ্ঞতা') }}</p>
      </div>
      @auth
        <a href="{{ route('stories.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">edit</span> {{ __t('গল্প শেয়ার করুন') }}
        </a>
      @endauth
    </div>

    @if ($stories->isEmpty())
      <x-empty-state icon="format_quote" title="{{ __t('এখনো কোনো গল্প প্রকাশিত হয়নি') }}" body="প্রথম গল্পটি আপনিই লিখতে পারেন।" />
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($stories as $story)
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-3">
            <div class="flex items-center justify-between">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <span class="font-body text-body-sm text-on-surface-variant">{{ place($story->category, __t('গল্প')) }}</span>
            </div>
            @if ($story->title)<h2 class="font-headline text-title-md text-on-surface">{{ content_t($story->title) }}</h2>@endif
            <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit(content_t($story->body), 220) }}</p>
            <div class="mt-auto pt-3 border-t border-outline-variant flex items-center justify-between font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1.5">
                <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed inline-flex items-center justify-center font-label text-label-sm">
                  {{ mb_substr($story->displayAuthor(), 0, 1) }}
                </span>
                {{ $story->displayAuthor() }}
              </span>
              <span class="inline-flex items-center gap-1 tabular-nums"><span class="material-symbols-outlined text-[16px]">favorite</span>{{ $story->likes_count }}</span>
            </div>
          </article>
        @endforeach
      </div>
      <div>{{ $stories->links() }}</div>
    @endif
  </div>
@endsection
