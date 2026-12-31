@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <form method="GET" action="{{ route('admin.analytics') }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4 flex flex-wrap items-end gap-3">
      <label class="block font-label text-label-md text-on-surface">{{ __t('সময়কাল') }}
        <select name="period" class="mt-1 min-w-44 rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
          @foreach ($periods as $key => $label)
            <option value="{{ $key }}" @selected($period === $key)>{{ $label }}</option>
          @endforeach
        </select>
      </label>
      <label class="block font-label text-label-md text-on-surface">{{ __t('শুরু') }}
        <input type="date" name="from" value="{{ $fromInput }}" class="mt-1 rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
        @error('from')<span class="block text-xs text-error">{{ $message }}</span>@enderror
      </label>
      <label class="block font-label text-label-md text-on-surface">{{ __t('শেষ') }}
        <input type="date" name="to" value="{{ $toInput }}" class="mt-1 rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
        @error('to')<span class="block text-xs text-error">{{ $message }}</span>@enderror
      </label>
      <button class="rounded-xl bg-primary px-5 py-2.5 font-label text-label-md text-on-primary">{{ __t('রিপোর্ট দেখুন') }}</button>
      <p class="w-full text-xs text-on-surface-variant">{{ __t('নির্বাচিত সময়') }}: {{ $rangeLabel }} · {{ __t('কাস্টম সময়সীমা সর্বোচ্চ ১ বছর।') }} · {{ __t('ভিজিট = HTML পেজ রিকোয়েস্ট; ভিজিটর শনাক্তকরণে IP সংরক্ষণ করা হয় না।') }}</p>
    </form>

    <section class="grid sm:grid-cols-2 xl:grid-cols-5 gap-3">
      @foreach ([
        __t('নতুন সদস্য') => $metrics['members'],
        __t('অনুমোদিত উপহার') => $metrics['listings'],
        __t('শুরু হওয়া হস্তান্তর') => $metrics['handovers'],
        __t('সম্পন্ন হস্তান্তর') => $metrics['completed'],
        __t('সম্পন্ন অনুদান') => $metrics['donations'],
        __t('সাইট ভিজিট') => $metrics['site_visits'],
        __t('ইউনিক ভিজিটর') => $metrics['site_visitors'],
      ] as $label => $value)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface-variant">{{ $label }}</p>
          <p class="mt-1 font-headline text-headline-sm text-on-surface tabular-nums">{{ number_format($value) }}</p>
        </div>
      @endforeach
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-4">
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('অনুদানের পরিমাণ') }}</p>
        <p class="mt-1 font-headline text-headline-sm text-on-surface tabular-nums">৳{{ number_format($metrics['donation_amount'], 2) }}</p>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('দিনভিত্তিক কার্যক্রম') }}</h2>
        <p class="font-body text-xs text-on-surface-variant">{{ __t('দেখার সংখ্যা সবসময়ের মোট; নির্বাচিত তারিখে ভাগ করা যায় না:') }} {{ number_format($metrics['views_all_time']) }}</p>
      </div>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[820px] text-left font-body text-body-sm">
          <thead><tr class="border-b border-outline-variant text-on-surface-variant">
            <th class="py-2 pr-3">{{ __t('তারিখ') }}</th>
            <th class="py-2 px-2">{{ __t('নতুন সদস্য') }}</th>
            <th class="py-2 px-2">{{ __t('উপহার অনুমোদন') }}</th>
            <th class="py-2 px-2">{{ __t('হস্তান্তর শুরু') }}</th>
            <th class="py-2 px-2">{{ __t('সম্পন্ন') }}</th>
            <th class="py-2 px-2">{{ __t('অনুদান') }}</th>
            <th class="py-2 px-2">{{ __t('ভিজিট') }}</th>
            <th class="py-2 px-2">{{ __t('ভিজিটর') }}</th>
            <th class="py-2 pl-2 text-right">{{ __t('অনুদানের পরিমাণ') }}</th>
          </tr></thead>
          <tbody>
            @foreach ($daily as $row)
              <tr data-day="{{ $row['date'] }}" class="border-b border-outline-variant/60 last:border-0">
                <td class="py-2 pr-3 text-on-surface">{{ \Carbon\Carbon::parse($row['date'])->isoFormat('D MMM YYYY') }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['members']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['listings']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['handovers']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['completed']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['donations']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['visits']) }}</td>
                <td class="py-2 px-2 tabular-nums">{{ number_format($row['visitors']) }}</td>
                <td class="py-2 pl-2 text-right tabular-nums">৳{{ number_format($row['donation_amount'], 2) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('নির্বাচিত সময়ের হস্তান্তর ফানেল') }}</h2>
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
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('নির্বাচিত সময়ে শীর্ষ বিভাগ') }}</h2>
        @forelse ($topCategories as $category)
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="inline-flex items-center gap-1.5"><span class="material-symbols-outlined text-primary text-[18px]">{{ $category->icon }}</span>{{ place($category) }}</span>
            <span class="tabular-nums text-on-surface-variant">{{ $category->listings_count }} {{ __t('উপহার') }}</span>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই সময়ে কোনো অনুমোদিত উপহার নেই।') }}</p>
        @endforelse
      </section>

      <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('নির্বাচিত সময়ে গেটওয়ে অনুযায়ী অনুদান') }}</h2>
        @forelse ($gateways as $gateway => $total)
          <div class="flex items-center justify-between font-body text-body-sm py-1.5 border-b border-outline-variant/60 last:border-0">
            <span class="text-on-surface">{{ ucfirst($gateway) }}</span>
            <span class="tabular-nums text-on-surface-variant">{{ $total }} {{ __t('টি লেনদেন') }}</span>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই সময়ে কোনো সম্পন্ন অনুদান নেই।') }}</p>
        @endforelse
      </section>
    </div>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('নির্বাচিত সময়ে জেলা অনুযায়ী নতুন হাব') }}</h2>
      <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
        @forelse ($byDistrict as $district)
          <div class="bg-surface-container rounded-xl p-3">
            <p class="font-label text-label-lg text-on-surface">{{ place($district) }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">{{ $district->hubs_count }} {{ __t('নতুন হাব') }}</p>
          </div>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই সময়ে কোনো নতুন হাব নেই।') }}</p>
        @endforelse
      </div>
    </section>
  </div>
@endsection
