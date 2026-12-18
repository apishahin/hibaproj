@php
  $wishItems = $homeWishes ?? collect();
@endphp
@if ($wishItems->isNotEmpty())
  <section class="shell space-y-4" aria-labelledby="community-wishes-heading">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <p class="font-label text-label-sm text-primary">{{ __t('প্রতিবেশীদের চাওয়া') }}</p>
        <h2 id="community-wishes-heading" class="font-headline text-title-lg text-on-surface">{{ __t('যে জিনিসগুলো দরকার') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('আপনার কাছে থাকলে, কাউকে উপহার দিয়ে সাহায্য করতে পারেন।') }}</p>
      </div>
      <a href="{{ route('wishes.index') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary">
        {{ __t('সব চাওয়া দেখুন') }} <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
      </a>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-3">
      @foreach ($wishItems as $wish)
        <article class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 flex flex-col gap-2">
          <div class="flex items-center justify-between gap-2">
            <span class="inline-flex items-center gap-1 rounded-full bg-primary-fixed px-2.5 py-1 font-label text-label-sm text-on-primary-fixed">
              <span class="material-symbols-outlined text-[15px]">{{ $wish->urgency === 'medical' ? 'medical_services' : ($wish->urgency === 'urgent' ? 'bolt' : 'favorite') }}</span>
              {{ $wish->urgencyLabel() }}
            </span>
            <span class="font-body text-[11px] text-on-surface-variant">{{ place($wish->district, 'ঢাকা') }}</span>
          </div>
          <h3 class="font-headline text-title-sm text-on-surface line-clamp-1">
            <a href="{{ route('wishes.show', $wish) }}" class="hover:text-primary">{{ content_t($wish->title) }}</a>
          </h3>
          <p class="font-body text-body-sm text-on-surface-variant line-clamp-2">{{ content_t($wish->story) }}</p>
          <div class="mt-auto flex items-center justify-between gap-2 border-t border-outline-variant pt-2">
            <span class="inline-flex items-center gap-1 font-body text-[11px] text-on-surface-variant">
              <span class="material-symbols-outlined text-[15px]">lock</span>{{ $wish->displayName() }}
            </span>
            <a href="{{ route('wishes.show', $wish) }}" class="font-label text-label-sm text-primary">{{ __t('সহায়তা করুন') }}</a>
          </div>
        </article>
      @endforeach
    </div>
  </section>
@endif
