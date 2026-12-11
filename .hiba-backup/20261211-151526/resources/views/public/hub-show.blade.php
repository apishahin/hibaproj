@extends('layouts.public')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="ব্রেডক্রাম্ব">
      <a href="{{ route('hubs.index') }}" class="hover:text-primary">সেফ হাব</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ $hub->name_bn }}</span>
    </nav>

    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
      <div class="h-48 bg-surface-container flex items-center justify-center relative">
        <div class="absolute inset-0 opacity-20"
             style="background-image: linear-gradient(#bec9c3 1px, transparent 1px), linear-gradient(90deg, #bec9c3 1px, transparent 1px); background-size: 28px 28px;"></div>
        <span class="material-symbols-outlined text-primary relative" style="font-size:56px;">location_on</span>
      </div>
      <div class="p-6 space-y-4">
        <div class="flex flex-wrap items-center gap-2">
          <x-status-chip tone="success" icon="shield_person">যাচাইকৃত হাব</x-status-chip>
          <x-status-chip tone="neutral" icon="schedule">{{ $hub->operating_hours }}</x-status-chip>
        </div>
        <h1 class="font-headline text-headline-lg text-on-surface">{{ $hub->name_bn }}</h1>
        <p class="font-body text-body-md text-on-surface-variant">{{ $hub->address_bn }}</p>
        <dl class="grid sm:grid-cols-2 gap-4 font-body text-body-sm">
          <div><dt class="text-on-surface-variant">দায়িত্বরত মধ্যস্থতাকারী</dt><dd class="text-on-surface font-medium">{{ $hub->mediator->name ?? 'নির্ধারিত হয়নি' }}</dd></div>
          <div><dt class="text-on-surface-variant">দৈনিক ধারণক্ষমতা</dt><dd class="text-on-surface font-medium">{{ $hub->max_daily_capacity }} হস্তান্তর</dd></div>
          <div><dt class="text-on-surface-variant">নিরাপত্তা অডিট স্কোর</dt><dd class="text-on-surface font-medium">{{ number_format($hub->safety_audit_score, 2) }} / ৫</dd></div>
          <div><dt class="text-on-surface-variant">দিনের আলো</dt><dd class="text-on-surface font-medium">{{ $hub->daylight_rating_pct }}%</dd></div>
        </dl>
        <div class="flex flex-wrap gap-2 pt-2">
          @foreach ($hub->accessibilityTags() as $tag)
            <span class="inline-flex items-center gap-1 bg-primary-fixed text-on-primary-fixed rounded-full px-3 py-1 font-label text-label-sm">{{ $tag }}</span>
          @endforeach
        </div>
      </div>
    </div>
  </div>
@endsection
