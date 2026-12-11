@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap gap-2">
      @foreach ($groups as $key => $g)
        <a href="{{ route('admin.settings.group', $key) }}"
           class="inline-flex items-center gap-1.5 rounded-xl px-4 py-2 font-label text-label-md border transition-colors
                  {{ $key === $group ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[18px]">{{ $g['icon'] }}</span> {{ $g['label'] }}
        </a>
      @endforeach
    </div>

    <form method="POST" action="{{ route('admin.settings.update', $group) }}"
          class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      @method('PUT')

      <div class="flex items-center gap-2 pb-3 border-b border-outline-variant">
        <span class="material-symbols-outlined text-primary">{{ $groups[$group]['icon'] }}</span>
        <h2 class="font-headline text-title-md text-on-surface">{{ $groups[$group]['label'] }}</h2>
      </div>

      @foreach ($groups[$group]['fields'] as $key => $meta)
        @php($field = str_replace('.', '_', $key))
        @if ($meta['type'] === 'bool')
          <label class="flex items-start gap-3 font-body text-body-md text-on-surface">
            <input type="checkbox" name="{{ $field }}" value="1" @checked($values[$key])
                   class="mt-1 w-4 h-4 rounded border-outline text-primary">
            <span>
              {{ $meta['label'] }}
              <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
            </span>
          </label>
        @else
          <div class="space-y-1">
            <label for="{{ $field }}" class="block font-label text-label-md text-on-surface">{{ $meta['label'] }}</label>
            <input id="{{ $field }}" name="{{ $field }}" type="{{ $meta['type'] === 'number' ? 'number' : 'text' }}"
                   value="{{ $values[$key] }}"
                   class="w-full rounded-xl border border-outline-variant bg-surface px-4 py-2.5 font-body text-body-md">
            <code class="block font-mono text-[11px] text-on-surface-variant">{{ $key }}</code>
          </div>
        @endif
      @endforeach

      <div class="flex flex-wrap gap-3 pt-2">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">save</span> সংরক্ষণ করুন
        </button>
        <a href="{{ route('admin.settings.system') }}" class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">monitor_heart</span> সিস্টেম হেলথ
        </a>
      </div>

      <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
        <span class="material-symbols-outlined text-[16px]">info</span>
        পরিবর্তন সঙ্গে সঙ্গে সাইটে কার্যকর হয় — কোনো কোড এডিট বা সার্ভার রিস্টার্ট লাগে না।
      </p>
    </form>
  </div>
@endsection
