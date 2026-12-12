@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('ডাইনামিক কনটেন্ট') }}</h2>
      <form method="POST" action="{{ route('admin.categories') }}" class="grid sm:grid-cols-3 gap-3">
        @csrf
        <p class="sm:col-span-3 font-body text-body-sm text-on-surface-variant">{{ __t('কনটেন্ট এডিটর (হোম ব্যানার, ফুটার টেক্সট) — প্ল্যাটফর্ম সেটিংস কী-ভ্যালু হিসেবে সংরক্ষিত।') }}</p>
      </form>
      <div class="grid sm:grid-cols-2 gap-3">
        @forelse ($pages as $page)
          <div class="bg-surface-container rounded-xl p-3">
            <p class="font-label text-label-md text-on-surface">{{ $page->key }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit(json_encode($page->value, JSON_UNESCAPED_UNICODE), 120) }}</p>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো কাস্টম কনটেন্ট নেই।') }}</p>
        @endforelse
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('গল্প মডারেশন') }}</h2>
      @foreach ($stories as $story)
        <div class="flex items-center justify-between gap-2 py-2 border-b border-outline-variant/60 last:border-0">
          <p class="font-body text-body-sm text-on-surface truncate">{{ content_t($story->title, \Illuminate\Support\Str::limit($story->body, 60)) }}</p>
          <x-status-chip :tone="$story->status === 'approved' ? 'success' : 'warning'">{{ $story->status }}</x-status-chip>
        </div>
      @endforeach
    </section>
  </div>
@endsection
