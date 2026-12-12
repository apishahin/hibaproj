@php
  /** ব্লক এডিটর — প্রতিটি ব্লক একটি <fieldset>, ইনডেক্স দিয়ে নাম দেওয়া (blocks[0][field]) */
  $blocks = $page->blocks ?: \App\Support\CmsBlocks::fromBody((string) $page->body_bn, $page->hero_path);
@endphp
<section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <div>
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('পেজ বিল্ডার') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('ব্লক যোগ করুন, ↑↓ দিয়ে সাজান, চাইলে মুছে ফেলুন — সবই কোড ছাড়া।') }}</p>
    </div>
    <div class="flex flex-wrap gap-2" x-data>
      @foreach (\App\Support\CmsBlocks::TYPES as $type => $meta)
        <form method="POST" action="{{ route('admin.cms.pages.blocks.add', $page->exists ? $page : 'new') }}">
          @csrf
          <input type="hidden" name="block_type" value="{{ $type }}">
          <button type="submit" class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-2.5 py-1.5 font-label text-label-sm text-on-surface hover:border-primary hover:bg-surface-container">
            <span class="material-symbols-outlined text-[16px]">{{ $meta['icon'] }}</span> {{ $meta['label'] }}
          </button>
        </form>
      @endforeach
    </div>
  </div>

  @if (empty($blocks))
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো ব্লক নেই — উপরের বাটন থেকে যোগ করুন।') }}</p>
  @endif

  <div class="space-y-3">
    @foreach ($blocks as $i => $block)
      @php($meta = \App\Support\CmsBlocks::TYPES[$block['type']] ?? null)
      <fieldset class="rounded-xl border border-outline-variant p-4 space-y-3">
        <legend class="px-1 font-label text-label-md text-primary inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">{{ $meta['icon'] ?? 'widgets' }}</span>
          {{ $i + 1 }}. {{ $meta['label'] ?? $block['type'] }}
        </legend>
        <input type="hidden" name="blocks[{{ $i }}][type]" value="{{ $block['type'] }}">
        @foreach ($meta['fields'] ?? [] as $field => $f)
          @php($value = $block[$field] ?? '')
          <div class="space-y-1">
            <label class="block font-label text-label-sm text-on-surface">{{ $f['label'] }}</label>
            @if ($f['type'] === 'textarea')
              <textarea name="blocks[{{ $i }}][{{ $field }}]" rows="3"
                        class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ $value }}</textarea>
            @else
              <input name="blocks[{{ $i }}][{{ $field }}]" type="{{ $f['type'] === 'number' ? 'number' : 'text' }}" value="{{ $value }}"
                     class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            @endif
          </div>
        @endforeach
        <div class="flex flex-wrap gap-2 pt-1">
          <button type="submit" form="blocks-form" name="move" value="{{ $i }}:up" class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">arrow_upward</span> {{ __t('উপরে') }}
          </button>
          <button type="submit" form="blocks-form" name="move" value="{{ $i }}:down" class="inline-flex items-center gap-1 rounded-lg bg-surface-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">arrow_downward</span> {{ __t('নিচে') }}
          </button>
          <button type="submit" form="blocks-form" name="remove" value="{{ $i }}"
                  onclick="return confirm(__t('এই ব্লকটি মুছে ফেলবেন?'))"
                  class="inline-flex items-center gap-1 rounded-lg bg-error-container text-on-error-container px-3 py-1.5 font-label text-label-sm">
            <span class="material-symbols-outlined text-[14px]">delete</span> {{ __t('মুছুন') }}
          </button>
        </div>
      </fieldset>
    @endforeach
  </div>

  @if (! empty($blocks))
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('পরিবর্তন শেষে নিচের') }} <strong>{{ __t('সংরক্ষণ') }}</strong> {{ __t('বাটনে চাপুন।') }}</p>
  @endif
</section>
