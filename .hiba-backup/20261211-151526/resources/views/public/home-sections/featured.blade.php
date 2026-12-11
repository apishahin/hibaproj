    {{-- ৩. কাছের উপহার --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
      <x-section-heading title="কাছের উপহার" subtitle="Nearby verified household gifts"
                        :link="route('listings.explore')" />
      @if ($featured->isEmpty())
        <x-empty-state icon="card_giftcard" title="এখনো কোনো উপহার প্রকাশিত হয়নি"
                       body="প্রথম উপহারটি আপনিই দিতে পারেন — ৬০ সেকেন্ডে তালিকা তৈরি করুন।"
                       :action="route('listings.create')" action-label="উপহার দিন" />
      @else
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-stretch">
          @foreach ($featured as $listing)
            <x-gift-card :listing="$listing" />
          @endforeach
        </div>
      @endif
    </section>
