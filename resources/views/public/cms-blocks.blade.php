@php
  use App\Support\CmsBlocks;
  $accent = $page->theme['accent'] ?? null;
  $style = $accent ? "--color-primary:{$accent} !important;--color-primary-hover:{$accent} !important;" : '';
@endphp
@if ($style)
  <style>.cms-page{ {{ $style }} }</style>
@endif

<div class="space-y-10 cms-page">
  @foreach ($page->blocks as $block)
    @switch($block['type'])

      @case('hero')
        @php($img = CmsBlocks::imageUrl($block['image'] ?? $page->hero_path))
        <section class="relative overflow-hidden rounded-2xl border border-outline-variant
                        {{ $img ? 'text-white' : 'bg-primary text-on-primary' }}">
          @if ($img)
            <img src="{{ $img }}" alt="{{ $block['title'] ?? '' }}" class="absolute inset-0 w-full h-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/30 to-black/10"></div>
          @endif
          <div class="relative px-6 py-12 lg:px-12 lg:py-16 max-w-3xl {{ ($page->theme['hero_align'] ?? 'left') === 'center' ? 'mx-auto text-center' : '' }}">
            @if ($block['title'] ?? null)
              <h1 class="font-display text-display-lg leading-tight">{{ $block['title'] }}</h1>
            @endif
            @if ($block['subtitle'] ?? null)
              <p class="mt-3 font-body text-body-lg opacity-90">{{ $block['subtitle'] }}</p>
            @endif
            @if (($block['button_label'] ?? null) && ($block['button_url'] ?? null))
              <a href="{{ $block['button_url'] }}" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-surface-container-lowest text-primary px-5 py-3 font-label text-label-lg">
                {{ $block['button_label'] }} <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
              </a>
            @endif
          </div>
        </section>
        @break

      @case('rich_text')
        <section class="prose-hiba max-w-none space-y-3">
          @if ($block['heading'] ?? null)
            <h2 class="font-headline text-title-lg text-on-surface">{{ $block['heading'] }}</h2>
          @endif
          <div class="font-body text-body-lg text-on-surface leading-relaxed">{!! $block['body'] ?? '' !!}</div>
        </section>
        @break

      @case('image')
        @php($img = CmsBlocks::imageUrl($block['image'] ?? null))
        @if ($img)
          <figure class="space-y-2">
            <img src="{{ $img }}" alt="{{ $block['caption'] ?? '' }}" class="w-full rounded-xl border border-outline-variant object-cover max-h-[520px]" loading="lazy">
            @if ($block['caption'] ?? null)
              <figcaption class="font-body text-body-sm text-on-surface-variant text-center">{{ $block['caption'] }}</figcaption>
            @endif
          </figure>
        @endif
        @break

      @case('gallery')
        @php($images = array_filter(array_map('trim', explode(',', (string) ($block['images'] ?? '')))))
        @if ($images)
          <section class="grid grid-cols-2 md:grid-cols-3 gap-3">
            @foreach ($images as $path)
              <img src="{{ CmsBlocks::imageUrl($path) }}" alt="" class="w-full h-40 object-cover rounded-xl border border-outline-variant" loading="lazy">
            @endforeach
          </section>
        @endif
        @break

      @case('cards')
        @php($items = CmsBlocks::lines($block['items'] ?? '', 3))
        <section class="space-y-4">
          @if ($block['heading'] ?? null)
            <h2 class="font-headline text-title-lg text-on-surface">{{ $block['heading'] }}</h2>
          @endif
          <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($items as [$icon, $title, $text])
              <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-2">
                <span class="material-symbols-outlined text-primary text-[28px]">{{ $icon ?: 'star' }}</span>
                <h3 class="font-label text-label-lg text-on-surface">{{ $title }}</h3>
                <p class="font-body text-body-sm text-on-surface-variant">{{ $text }}</p>
              </div>
            @endforeach
          </div>
        </section>
        @break

      @case('steps')
        @php($items = CmsBlocks::lines($block['items'] ?? '', 2))
        <section class="space-y-4">
          @if ($block['heading'] ?? null)
            <h2 class="font-headline text-title-lg text-on-surface">{{ $block['heading'] }}</h2>
          @endif
          <ol class="space-y-3">
            @foreach ($items as $n => [$title, $text])
              <li class="flex gap-3 rounded-xl border border-outline-variant bg-surface-container-lowest p-4">
                <span class="w-8 h-8 shrink-0 rounded-full bg-primary text-on-primary flex items-center justify-center font-label">{{ $n + 1 }}</span>
                <div>
                  <p class="font-label text-label-lg text-on-surface">{{ $title }}</p>
                  <p class="font-body text-body-sm text-on-surface-variant">{{ $text }}</p>
                </div>
              </li>
            @endforeach
          </ol>
        </section>
        @break

      @case('faq')
        @php($items = CmsBlocks::lines($block['items'] ?? '', 2))
        <section class="space-y-3">
          @if ($block['heading'] ?? null)
            <h2 class="font-headline text-title-lg text-on-surface">{{ $block['heading'] }}</h2>
          @endif
          @foreach ($items as [$q, $a])
            <details class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4">
              <summary class="font-label text-label-lg text-on-surface cursor-pointer">{{ $q }}</summary>
              <p class="mt-2 font-body text-body-md text-on-surface-variant">{{ $a }}</p>
            </details>
          @endforeach
        </section>
        @break

      @case('cta')
        <section class="rounded-2xl bg-primary text-on-primary p-8 text-center space-y-3">
          <h2 class="font-headline text-title-lg">{{ $block['title'] ?? '' }}</h2>
          @if ($block['body'] ?? null)<p class="font-body text-body-md opacity-90">{{ $block['body'] }}</p>@endif
          @if (($block['button_label'] ?? null) && ($block['button_url'] ?? null))
            <a href="{{ $block['button_url'] }}" class="inline-flex items-center gap-2 rounded-xl bg-surface-container-lowest text-primary px-5 py-3 font-label text-label-lg">
              {{ $block['button_label'] }}
            </a>
          @endif
        </section>
        @break

      @case('recent_gifts')
        @php($gifts = \App\Models\Listing::approved()->latest()->limit(min(8, max(1, (int) ($block['limit'] ?: 4))))->get())
        <section class="space-y-4">
          <h2 class="font-headline text-title-lg text-on-surface">{{ $block['heading'] ?: 'সাম্প্রতিক উপহার' }}</h2>
          <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ($gifts as $gift)
              <a href="{{ route('listings.show', $gift) }}" class="rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden hover:border-primary">
                <x-gift-media :listing="$gift" class="w-full h-32" />
                <div class="p-3">
                  <p class="font-label text-label-md text-on-surface line-clamp-1">{{ $gift->title }}</p>
                  <p class="font-body text-body-sm text-on-surface-variant">{{ $gift->district->name_bn ?? '' }}</p>
                </div>
              </a>
            @endforeach
          </div>
        </section>
        @break

      @case('stats')
        @php($s = \App\Support\HomeLayouts::stats())
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
          @foreach ([['handovers', 'handshake', 'হস্তান্তর'], ['gifts', 'card_giftcard', 'উপহার'], ['members', 'group', 'সদস্য'], ['hubs', 'hub', 'সেফ হাব']] as [$k, $i, $l])
            <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-4 text-center">
              <span class="material-symbols-outlined text-primary">{{ $i }}</span>
              <p class="font-display text-display-sm text-on-surface">{{ \App\Support\Locale::number(number_format($s[$k] ?? 0)) }}+</p>
              <p class="font-body text-body-sm text-on-surface-variant">{{ $l }}</p>
            </div>
          @endforeach
        </section>
        @break

      @case('contact')
        <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-6 space-y-3">
          <p class="font-body text-body-md text-on-surface">{{ $block['body'] ?? '' }}</p>
          <div class="flex flex-wrap gap-4 font-label text-label-md">
            <a class="text-primary inline-flex items-center gap-1" href="tel:{{ settings('site.support_phone') }}">
              <span class="material-symbols-outlined text-[18px]">call</span>{{ settings('site.support_phone') }}
            </a>
            <a class="text-primary inline-flex items-center gap-1" href="mailto:{{ settings('site.support_email') }}">
              <span class="material-symbols-outlined text-[18px]">mail</span>{{ settings('site.support_email') }}
            </a>
          </div>
        </section>
        @break

    @endswitch
  @endforeach
</div>
