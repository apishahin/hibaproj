@extends('layouts.admin')

@section('content')
  <div class="space-y-5">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('সেফ হাব ব্যবস্থাপনা') }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ \App\Support\Locale::number($hubs->count()) }}{{ __t('টি হাব · চালু') }} {{ \App\Support\Locale::number($hubs->where('is_active', true)->count()) }}{{ __t('টি। হাবের ছবি, খোলার সময়, সুবিধা ও মধ্যস্থতাকারী এখান থেকেই ঠিক করুন।') }}
        </p>
      </div>
      <a href="{{ route('admin.hubs.create') }}"
         class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">add_location_alt</span> {{ __t('নতুন হাব যোগ করুন') }}
      </a>
    </div>

    @if ($hubs->isEmpty())
      <x-empty-state icon="location_off" title="{{ __t('কোনো হাব নেই') }}" body="একটি হাব যোগ করে সদস্যদের হস্তান্তরের নিরাপদ জায়গা ঠিক করে দিন।" />
    @else
      <div class="grid sm:grid-cols-2 xl:grid-cols-3 gap-4">
        @foreach ($hubs as $hub)
          <article class="rounded-xl border border-outline-variant bg-surface-container-lowest overflow-hidden flex flex-col">
            <div class="h-28 bg-surface-container relative">
              @if ($hub->coverUrl())
                <img src="{{ $hub->coverUrl() }}" alt="" class="w-full h-full object-cover">
              @else
                <div class="w-full h-full flex items-center justify-center">
                  <span class="material-symbols-outlined text-primary/60" style="font-size:40px;">location_on</span>
                </div>
              @endif
              <span class="absolute top-2 right-2">
                <x-status-chip :tone="$hub->is_active ? 'success' : 'neutral'" :icon="$hub->is_active ? 'check_circle' : 'pause_circle'">
                  {{ $hub->is_active ? __t('চালু') : __t('বন্ধ') }}
                </x-status-chip>
              </span>
            </div>

            <div class="p-4 space-y-2 flex-1 flex flex-col">
              <div>
                <h2 class="font-headline text-title-sm text-on-surface font-bold">{{ place($hub) }}</h2>
                <p class="font-body text-body-sm text-on-surface-variant">{{ place($hub->district, '—') }}</p>
              </div>

              <dl class="grid grid-cols-2 gap-1 font-body text-[12px] text-on-surface-variant">
                <div><dt class="inline">{{ __t('হস্তান্তর') }} </dt><dd class="inline text-on-surface">{{ \App\Support\Locale::number($hub->handovers_count) }}</dd></div>
                <div><dt class="inline">{{ __t('ধারণক্ষমতা') }} </dt><dd class="inline text-on-surface">{{ \App\Support\Locale::number($hub->max_daily_capacity) }}{{ __t('দিন') }}</dd></div>
                <div class="col-span-2"><dt class="inline">{{ __t('মধ্যস্থতাকারী') }} </dt><dd class="inline text-on-surface">{{ content_t($hub->mediator?->name ?? '', __t('নির্ধারিত হয়নি')) }}</dd></div>
                <div class="col-span-2"><dt class="inline">{{ __t('সময়') }} </dt><dd class="inline text-on-surface">{{ $hub->operating_hours ? content_t($hub->operating_hours) : __t('উল্লেখ নেই') }}</dd></div>
              </dl>

              <div class="flex flex-wrap gap-1.5 pt-1 mt-auto">
                <a href="{{ route('admin.hubs.edit', $hub) }}"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm hover:bg-surface-container">
                  <span class="material-symbols-outlined text-[16px]">edit</span> {{ __t('সম্পাদনা') }}
                </a>
                <a href="{{ route('hubs.show', $hub) }}" target="_blank"
                   class="inline-flex items-center gap-1 rounded-lg border border-outline-variant px-3 py-1.5 font-label text-label-sm hover:bg-surface-container">
                  <span class="material-symbols-outlined text-[16px]">open_in_new</span> {{ __t('প্রোফাইল') }}
                </a>
                <form method="POST" action="{{ route('admin.hubs.toggle', $hub) }}" class="ml-auto">
                  @csrf
                  <button class="inline-flex items-center gap-1 rounded-lg px-3 py-1.5 font-label text-label-sm {{ $hub->is_active ? 'bg-surface-container text-on-surface-variant' : 'bg-primary text-on-primary' }}">
                    <span class="material-symbols-outlined text-[16px]">{{ $hub->is_active ? 'pause_circle' : 'play_circle' }}</span>
                    {{ $hub->is_active ? __t('বন্ধ করুন') : __t('চালু করুন') }}
                  </button>
                </form>
              </div>
            </div>
          </article>
        @endforeach
      </div>
    @endif
  </div>
@endsection
