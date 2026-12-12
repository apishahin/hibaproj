@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('লোকেশন ব্যবস্থাপনা') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('বিভাগ → জেলা → উপজেলা → ইউনিয়ন — অ্যাডমিন নিজেই যোগ/নিষ্ক্রিয়/মুছতে পারেন।') }}</p>
      </div>
      <a href="{{ route('admin.locations') }}" class="inline-flex items-center gap-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-4 py-2 font-label text-label-md">
        <span class="material-symbols-outlined text-[18px]">tune</span> {{ __t('ফিল্ড সেটিংস') }}
      </a>
    </div>

    {{-- স্তর ট্যাব --}}
    <div class="flex flex-wrap gap-2">
      @foreach (['division' => __t('বিভাগ'), 'district' => __t('জেলা'), 'upazila' => __t('উপজেলা'), 'union' => __t('ইউনিয়ন')] as $key => $label)
        <a href="{{ route('admin.locations.manage', ['level' => $key] + (request('q') ? ['q' => request('q')] : [])) }}"
           class="rounded-xl px-4 py-2 font-label text-label-md border {{ $level === $key ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant' }}">
          {{ $label }}
        </a>
      @endforeach
      <form method="GET" class="flex items-center gap-2 ml-auto">
        <input type="hidden" name="level" value="{{ $level }}">
        <input name="q" value="{{ request('q') }}" placeholder="{{ __t('নাম খুঁজুন') }}"
               class="rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
        <button class="bg-surface-container rounded-xl px-3 py-2 font-label text-label-md">{{ __t('খুঁজুন') }}</button>
      </form>
    </div>

    {{-- নতুন যোগ --}}
    <form method="POST" action="{{ route('admin.locations.store') }}"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 grid sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
      @csrf
      <input type="hidden" name="level" value="{{ $level }}">
      <div class="space-y-1">
        <label class="block font-label text-label-md text-on-surface">{{ __t('নাম (বাংলা)') }}</label>
        <input name="name_bn" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
      </div>
      <div class="space-y-1">
        <label class="block font-label text-label-md text-on-surface">{{ __t('নাম (English)') }}</label>
        <input name="name_en" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
      </div>
      @if ($level !== 'division')
        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">{{ __t('কোনটির অধীনে') }}</label>
          <select name="parent_id" required class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            @foreach ($level === 'district' ? $divisions : ($level === 'upazila' ? $districts : $upazilas) as $parent)
              <option value="{{ $parent->id }}">{{ place($parent) }}</option>
            @endforeach
          </select>
        </div>
      @endif
      @if ($level === 'union')
        <div class="space-y-1">
          <label class="block font-label text-label-md text-on-surface">{{ __t('ধরন') }}</label>
          <select name="type" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-body-md">
            <option value="union">{{ __t('ইউনিয়ন') }}</option>
            <option value="pourashava">{{ __t('পৌরসভা') }}</option>
            <option value="city">{{ __t('সিটি') }}</option>
          </select>
        </div>
      @endif
      <button class="inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">add</span> {{ __t('যোগ করুন') }}
      </button>
    </form>

    {{-- তালিকা --}}
    <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-x-auto">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3">{{ __t('নাম') }}</th>
            <th class="px-4 py-3">English</th>
            <th class="px-4 py-3">{{ __t('অধীনে') }}</th>
            <th class="px-4 py-3">{{ __t('অবস্থা') }}</th>
            <th class="px-4 py-3 text-right">{{ __t('কাজ') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($rows as $row)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-2.5 text-on-surface">{{ place($row) }}</td>
              <td class="px-4 py-2.5 text-on-surface-variant">{{ $row->name_en }}</td>
              <td class="px-4 py-2.5 text-on-surface-variant">
                {{ $row->division->name_bn ?? ($row->district->name_bn ?? ($row->upazila->name_bn ?? '—')) }}
              </td>
              <td class="px-4 py-2.5">
                <span class="rounded-full px-2 py-0.5 font-label text-label-sm {{ $row->is_active ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant' }}">
                  {{ $row->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}
                </span>
              </td>
              <td class="px-4 py-2.5">
                <div class="flex items-center justify-end gap-2">
                  <form method="POST" action="{{ route('admin.locations.toggle', [$level, $row->id]) }}">
                    @csrf
                    <button class="bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-1.5 font-label text-label-sm">
                      {{ $row->is_active ? 'নিষ্ক্রিয়' : 'সক্রিয়' }}
                    </button>
                  </form>
                  <form method="POST" action="{{ route('admin.locations.destroy', [$level, $row->id]) }}" onsubmit="return confirm('মুছে ফেলবেন? এর অধীনের সব কিছুও মুছে যাবে।')">
                    @csrf
                    <button class="bg-error-container text-on-error-container rounded-lg px-3 py-1.5 font-label text-label-sm">{{ __t('মুছুন') }}</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">{{ __t('কোনো এন্ট্রি নেই।') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
    {{ $rows->links() }}
  </div>
@endsection
