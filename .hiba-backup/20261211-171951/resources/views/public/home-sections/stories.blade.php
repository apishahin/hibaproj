    {{-- ৭. সাম্প্রতিক কৃতজ্ঞতা --}}
    @if ($stories->isNotEmpty())
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-section-heading title="কৃতজ্ঞতার দেয়াল" subtitle="Gratitude wall" :link="route('stories.index')" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($stories as $story)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-4">{{ \Illuminate\Support\Str::limit($story->body, 160) }}</p>
              <div class="flex items-center justify-between gap-2 pt-1 border-t border-outline-variant/60">
                <span class="font-label text-label-md text-on-surface inline-flex items-center gap-1.5">
                  <img src="{{ $story->author?->avatarUrl() }}" alt="" class="w-6 h-6 rounded-full border border-outline-variant">
                  {{ $story->displayAuthor() }}
                </span>
                <span class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                  <span class="material-symbols-outlined text-[14px] text-secondary">volunteer_activism</span>
                  {{ \App\Support\Locale::number($story->likes_count ?? 0) }}
                </span>
              </div>
            </article>
          @endforeach
        </div>
      </section>
    @endif
