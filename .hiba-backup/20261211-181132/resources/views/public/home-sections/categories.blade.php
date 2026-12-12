{{-- ক্যাটাগরি গ্রিড --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
  <x-section-heading title="কী খুঁজছেন?" subtitle="Browse by category" :link="route('listings.explore')" link-label="সব দেখুন" />
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4">
    @foreach ($categories as $category)
      <a href="{{ route('listings.explore', ['category' => $category->slug]) }}"
         class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 text-center space-y-2 hover:border-primary transition-colors">
        <span class="material-symbols-outlined text-primary">{{ $category->icon ?? 'category' }}</span>
        <p class="font-label text-label-md text-on-surface">{{ $category->name_bn }}</p>
      </a>
    @endforeach
  </div>
</section>
