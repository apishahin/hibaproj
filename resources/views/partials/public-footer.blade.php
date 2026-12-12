<footer class="bg-surface-container-low border-t border-outline-variant" data-component-id="public-footer">
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface">{{ __t('প্ল্যাটফর্ম') }}</h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="{{ route('home') }}" class="hover:text-primary">{{ __t('হোম') }}</a></li>
          <li><a href="{{ route('listings.explore') }}" class="hover:text-primary">{{ __t('উপহার খুঁজুন') }}</a></li>
          <li><a href="{{ route('wishes.index') }}" class="hover:text-primary">{{ __t('কমিউনিটি উইশলিস্ট') }}</a></li>
          <li><a href="{{ route('campaigns.index') }}" class="hover:text-primary">{{ __t('ক্যাম্পেইনসমূহ') }}</a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface">{{ __t('সহযোগিতা') }}</h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="{{ route('listings.create') }}" class="hover:text-primary">{{ __t('উপহার দিন') }}</a></li>
          <li><a href="{{ route('hubs.index') }}" class="hover:text-primary">{{ __t('সেফ হাব তালিকা') }}</a></li>
          <li><a href="{{ route('volunteer.create') }}" class="hover:text-primary">{{ __t('স্বেচ্ছাসেবী আবেদন') }}</a></li>
          <li><a href="{{ route('pages.how') }}" class="hover:text-primary">{{ __t('কিভাবে কাজ করে') }}</a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface">{{ __t('নিরাপত্তা ও নীতি') }}</h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="{{ route('safety.index') }}" class="hover:text-primary">{{ __t('নিরাপত্তা কেন্দ্র') }}</a></li>
          <li><a href="{{ route('legal.show', 'privacy') }}" class="hover:text-primary">{{ __t('গোপনীয়তা নীতি') }}</a></li>
          <li><a href="{{ route('legal.show', 'terms') }}" class="hover:text-primary">{{ __t('ব্যবহারের শর্তাবলি') }}</a></li>
          <li><a href="{{ route('legal.show', 'charter') }}" class="hover:text-primary">{{ __t('কমিউনিটি সনদ') }}</a></li>
        </ul>
      </div>
      <div class="space-y-3">
        <h3 class="font-headline text-title-sm text-on-surface">{{ __t('কমিউনিটি') }}</h3>
        <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
          <li><a href="{{ route('stories.index') }}" class="hover:text-primary">{{ __t('কৃতজ্ঞতা ও গল্প') }}</a></li>
          <li><a href="{{ route('impact.index') }}" class="hover:text-primary">{{ __t('প্রভাব ও স্বচ্ছতা') }}</a></li>
          <li><a href="{{ route('legal.show', 'partners') }}" class="hover:text-primary">{{ __t('সহযোগী সংস্থা') }}</a></li>
          <li><a href="{{ route('safety.index') }}" class="hover:text-primary">{{ __t('সহায়তা ডেস্ক') }}</a></li>
        </ul>
      </div>
    </div>
    <div class="pt-6 border-t border-outline-variant flex flex-col sm:flex-row items-center justify-between gap-3">
      @php($footerPages = \App\Models\CmsPage::inFooter())
      @if ($footerPages->isNotEmpty())<nav class="flex flex-wrap gap-x-4 gap-y-1 pb-2">
          @foreach ($footerPages as $footerPage)
            <a href="{{ $footerPage->publicUrl() }}" class="font-body text-body-sm text-primary hover:underline">{{ $footerPage->menuLabel() }}</a>
          @endforeach
        </nav>
      @endif
      <p class="font-body text-body-sm text-on-surface-variant">{{ \App\Support\Locale::text(settings('site.name'), 'হীবা') }} — {{ \App\Support\Locale::text(settings('site.tagline'), 'মর্যাদাপূর্ণ প্রতিবেশী সহযোগিতা প্ল্যাটফর্ম') }}।</p>
      @if (settings('site.support_phone'))
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সহায়তা:') }}<a class="text-primary" href="tel:{{ settings('site.support_phone') }}">{{ settings('site.support_phone') }}</a></p>
      @endif
      @if (settings('site.support_email'))
        <p class="font-body text-body-sm text-on-surface-variant"><a class="text-primary" href="mailto:{{ settings('site.support_email') }}">{{ settings('site.support_email') }}</a></p>
      @endif
      <p class="font-bilingual text-bilingual-hint text-on-surface-variant tabular-nums">{{ __t('© 2026 Hiba Civic Mutual Aid') }}</p>
    </div>
  </div>
</footer>
