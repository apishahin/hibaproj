@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <nav class="flex items-center gap-1 font-body text-body-sm text-on-surface-variant" aria-label="ব্রেডক্রাম্ব">
      <a href="{{ route('home') }}" class="hover:text-primary">হোম</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <a href="{{ route('listings.explore') }}" class="hover:text-primary">উপহার খুঁজুন</a>
      <span class="material-symbols-outlined text-[16px]">chevron_right</span>
      <span class="text-on-surface">{{ $listing->title }}</span>
    </nav>

    <div class="grid lg:grid-cols-[1.4fr_1fr] gap-8">
      {{-- বাম পাশ --}}
      <div class="space-y-6">
        <x-gift-media :listing="$listing" class="w-full h-72 sm:h-96 rounded-xl border border-outline-variant" />

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex flex-wrap items-center gap-2">
            <x-status-chip tone="warning" icon="auto_awesome">{{ $listing->conditionLabel() }}</x-status-chip>
            <x-status-chip tone="success" icon="menu_book">{{ $listing->category->name_bn ?? 'সাধারণ' }}</x-status-chip>
            <x-status-chip tone="neutral" icon="schedule">প্রকাশিত: {{ $listing->approved_at?->diffForHumans() ?? 'সদ্য' }}</x-status-chip>
          </div>

          <h1 class="font-headline text-headline-lg text-on-surface">{{ $listing->title }}</h1>
          <p class="font-body text-body-lg text-on-surface-variant whitespace-pre-line">{{ $listing->description }}</p>

          <dl class="grid grid-cols-2 gap-4 pt-2 border-t border-outline-variant font-body text-body-sm">
            <div>
              <dt class="text-on-surface-variant">হস্তান্তর পদ্ধতি</dt>
              <dd class="text-on-surface font-medium">{{ \App\Models\Listing::HANDOVER_MODES[$listing->handover_mode] ?? '—' }}</dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">এলাকা</dt>
              <dd class="text-on-surface font-medium">{{ $listing->district->name_bn ?? '—' }}{{ $listing->upazila ? ', '.$listing->upazila->name_bn : '' }}</dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">পছন্দের সেফ হাব</dt>
              <dd class="text-on-surface font-medium">{{ $listing->preferredHub->name_bn ?? 'যেকোনো নিকটস্থ হাব' }}</dd>
            </div>
            <div>
              <dt class="text-on-surface-variant">অবস্থা</dt>
              <dd class="text-on-surface font-medium">{{ $listing->statusLabel() }}</dd>
            </div>
          </dl>
        </div>

        <div class="bg-surface-container-low border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">verified_user</span> নিরাপদ হস্তান্তরের অঙ্গীকার
          </h2>
          <ul class="space-y-2 font-body text-body-sm text-on-surface-variant">
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> ফোন নম্বর কখনো প্রকাশ করা হয় না — সব সমন্বয় ইন-অ্যাপ চ্যাটে।</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> হস্তান্তর হয় যাচাইকৃত সেফ হাবে, মধ্যস্থতাকারীর উপস্থিতিতে।</li>
            <li class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">check</span> ৬-সংখ্যার PIN শুধু উপহারদাতা ও মধ্যস্থতাকারী যাচাই করেন।</li>
          </ul>
        </div>
      </div>

      {{-- ডান পাশ --}}
      <aside class="space-y-5">
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
          <div class="flex items-center gap-3">
            <div class="w-12 h-12 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-headline text-title-md">
              {{ $listing->donor->initials() }}
            </div>
            <div>
              <p class="font-label text-label-lg text-on-surface">{{ $listing->donor->name }}</p>
              <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
                <span class="material-symbols-outlined text-[16px] text-primary">verified</span>
                {{ $listing->donor->trustLabel() }} • কর্ম {{ $listing->donor->karma_points }}
              </p>
            </div>
          </div>

          @auth
            <form method="POST" action="{{ route('saved.toggle', $listing) }}">
              @csrf
              <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
                <span class="material-symbols-outlined">{{ $saved ? 'bookmark_remove' : 'bookmark_add' }}</span>
                <span>{{ $saved ? 'সংরক্ষণ থেকে সরান' : 'সংরক্ষণ করুন' }}</span>
              </button>
            </form>
            @if (auth()->id() === $listing->donor_id)
              <a href="{{ route('listings.edit', $listing) }}" class="w-full inline-flex items-center justify-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2.5 font-label text-label-lg">
                <span class="material-symbols-outlined">edit</span> তালিকা সম্পাদনা
              </a>
            @endif
          @else
            <a href="{{ route('login') }}" class="w-full inline-flex items-center justify-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-3 font-label text-label-lg">
              <span class="material-symbols-outlined">login</span> যোগাযোগের অনুরোধ পাঠান
            </a>
            <p class="font-body text-body-sm text-on-surface-variant text-center">যোগাযোগের অনুরোধ পাঠাতে লগইন প্রয়োজন — আপনার ফোন নম্বর গোপন থাকবে।</p>
          @endauth
        </div>

        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
          <h2 class="font-headline text-title-md text-on-surface">পছন্দের সেফ হাব</h2>
          @if ($listing->preferredHub)
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ $listing->preferredHub->name_bn }}<br>
              {{ $listing->preferredHub->address_landmark_bn }} • {{ $listing->preferredHub->operating_hours }}
            </p>
            <a href="{{ route('hubs.show', $listing->preferredHub) }}" class="inline-flex items-center gap-1 text-primary font-label text-label-lg">
              হাবের বিস্তারিত <span class="material-symbols-outlined">arrow_forward</span>
            </a>
          @else
            <p class="font-body text-body-sm text-on-surface-variant">সমন্বয়ের সময় নিকটস্থ যেকোনো সেফ হাব বেছে নেওয়া যাবে।</p>
          @endif
        </div>
      </aside>
    </div>

    @if ($similar->isNotEmpty())
      <section class="space-y-4 pt-4">
        <x-section-heading title="একই ধরনের উপহার" subtitle="Similar gifts" :link="route('listings.explore', ['category' => $listing->category->slug ?? null])" />
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          @foreach ($similar as $item)
            <x-gift-card :listing="$item" />
          @endforeach
        </div>
      </section>
    @endif
  </div>
@endsection
