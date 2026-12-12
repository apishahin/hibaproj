@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">হস্তান্তর ফানেল</h2>
      @php $top = max(1, collect($funnel)->max()); @endphp
      @foreach ($funnel as $label => $value)
        <div class="space-y-1">
          <div class="flex items-center justify-between font-body text-body-sm">
            <span class="text-on-surface">{{ $label }}</span>
            <span class="tabular-nums text-on-surface-variant">{{ number_format($value) }}</span>
          </div>
          <div class="h-3 rounded-full bg-surface-container-high overflow-hidden">
            <div class="h-full bg-primary" style="width: {{ round($value / $top * 100) }}%"></div>
          </div>
        </div>
      @endforeach
    </section>

    <div class="grid lg:grid-cols-2 gap-6">
      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">শীর্ষ বিভাগ</h2>
        @foreach ($topCategories as $category)
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">{{ $category->icon }}</span>{{ $category->name_bn }}</span>
            <span class="tabular-nums text-on-surface-variant">{{ $category->listings_count }} উপহার</span>
          </div>
        @endforeach
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">গেটওয়ে অনুযায়ী অনুদান</h2>
        @forelse ($gateways as $gateway => $total)
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="text-on-surface">{{ ucfirst($gateway) }}</span>
            <span class="tabular-nums text-on-surface-variant">{{ $total }} টি লেনদেন</span>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">কোনো তথ্য নেই।</p>
        @endforelse
      </section>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">জেলা অনুযায়ী হাব</h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @foreach ($byDistrict as $district)
          <div class="bg-surface-container rounded-xl p-3">
            <p class="font-label text-label-lg text-on-surface">{{ $district->name_bn }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $district->hubs_count }} হাব</p>
          </div>
        @endforeach
      </div>
    </section>
  </div>
@endsection
