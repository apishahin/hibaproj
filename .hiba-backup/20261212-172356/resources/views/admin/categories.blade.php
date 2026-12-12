@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('নতুন ক্যাটাগরি') }}</h2>
      <form method="POST" action="{{ route('admin.categories.store') }}" class="grid sm:grid-cols-4 gap-3 items-end">
        @csrf
        <x-form.field name="name_bn" label="{{ __t('নাম (বাংলা)') }}" required />
        <x-form.field name="name_en" label="{{ __t('নাম (English)') }}" required />
        <x-form.field name="slug" label="Slug" required placeholder="e.g. books" />
        <x-form.field name="sort_order" label="{{ __t('ক্রম') }}" type="number" value="10" />
        <div class="sm:col-span-4">
          <button class="inline-flex items-center gap-2 bg-primary text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
            <span class="material-symbols-outlined">add</span> {{ __t('যোগ করুন') }}
          </button>
        </div>
      </form>
    </section>

    <section class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3">{{ __t('আইকন') }}</th><th class="px-4 py-3">{{ __t('নাম') }}</th><th class="px-4 py-3">Slug</th><th class="px-4 py-3">{{ __t('ক্রম') }}</th><th class="px-4 py-3">{{ __t('তালিকা') }}</th><th class="px-4 py-3">{{ __t('অবস্থা') }}</th></tr>
        </thead>
        <tbody>
          @foreach ($categories as $category)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3"><span class="material-symbols-outlined text-primary">{{ $category->icon }}</span></td>
              <td class="px-4 py-3 font-label text-on-surface">{{ place($category) }} <span class="text-on-surface-variant font-body text-body-xs">/ {{ $category->name_en }}</span></td>
              <td class="px-4 py-3 tabular-nums">{{ $category->slug }}</td>
              <td class="px-4 py-3 tabular-nums">{{ $category->sort_order }}</td>
              <td class="px-4 py-3 tabular-nums">{{ $category->listings_count }}</td>
              <td class="px-4 py-3"><x-status-chip :tone="$category->is_active ? 'success' : 'neutral'">{{ $category->is_active ? 'সক্রিয়' : 'নিষ্ক্রিয়' }}</x-status-chip></td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('ফুটার এডিটর') }}</h2>
      @forelse ($footer as $item)
        <div class="bg-surface-container rounded-xl p-3">
          <p class="font-label text-label-md text-on-surface">{{ $item->key }}</p>
          <p class="font-body text-body-sm text-on-surface-variant">{{ json_encode($item->value, JSON_UNESCAPED_UNICODE) }}</p>
        </div>
      @empty
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('ফুটার লিংকগুলো ডিফল্ট হিসেবে ব্যবহৃত হচ্ছে। কাস্টম করতে platform_settings-এ') }} <code>footer</code> {{ __t('গ্রুপে কী যোগ করুন।') }}</p>
      @endforelse
    </section>
  </div>
@endsection
