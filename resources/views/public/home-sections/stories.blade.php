    {{-- ৭. সাম্প্রতিক কৃতজ্ঞতা --}}
    @if ($stories->isNotEmpty())
      <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
        <x-section-heading title="কৃতজ্ঞতার দেয়াল" subtitle="Gratitude wall" :link="route('stories.index')" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($stories as $story)
            <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
              <span class="material-symbols-outlined text-primary">format_quote</span>
              <p class="font-body text-body-sm text-on-surface-variant line-clamp-4">{{ \Illuminate\Support\Str::limit($story->body, 160) }}</p>
              <p class="font-label text-label-md text-on-surface">{{ $story->displayAuthor() }}</p>
            </article>
          @endforeach
        </div>
      </section>
    @endif
