{{-- অ্যাডমিন-নির্মিত পেজ --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
  <x-section-heading title="জেনে রাখুন" subtitle="Information pages" :link="route('listings.explore')" link-label="উপহার দেখুন" />
  <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
    @foreach ($extraPages as $cmsPage)
      <a href="{{ $cmsPage->publicUrl() }}"
         class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden hover:border-primary transition-colors flex flex-col">
        @if ($cmsPage->thumbUrl())
          <img src="{{ $cmsPage->thumbUrl() }}" alt="{{ $cmsPage->title_bn }}" class="w-full h-36 object-cover">
        @endif
        <div class="p-5 space-y-2">
          <h3 class="font-headline text-title-md text-on-surface">{{ $cmsPage->title_bn }}</h3>
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-3">{{ $cmsPage->excerpt ?: Str::limit(strip_tags($cmsPage->bodyHtml()), 120) }}</p>
        </div>
      </a>
    @endforeach
  </div>
</section>
