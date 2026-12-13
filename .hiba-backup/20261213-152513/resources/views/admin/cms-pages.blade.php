@extends('layouts.admin')

@section('content')
  <div class="space-y-5">
    <div class="flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-headline text-title-md text-on-surface">{{ __t('পেজ ব্যবস্থাপনা') }}</h2>
        <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নতুন পেজ তৈরি করুন, মেনুতে দেখান, প্রকাশ/অপ্রকাশ করুন।') }}</p>
      </div>
      <a href="{{ route('admin.cms.pages.create') }}"
         class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined text-[18px]">add</span> {{ __t('নতুন পেজ') }}
      </a>
    </div>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr>
            <th class="px-4 py-3">{{ __t('শিরোনাম') }}</th>
            <th class="px-4 py-3">{{ __t('ঠিকানা') }}</th>
            <th class="px-4 py-3">{{ __t('মেনুতে') }}</th>
            <th class="px-4 py-3">{{ __t('অবস্থা') }}</th>
            <th class="px-4 py-3 text-right">{{ __t('কাজ') }}</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($pages as $page)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 text-on-surface">{{ $page->title_bn }}</td>
              <td class="px-4 py-3"><a href="{{ route('cms.show', $page->slug) }}" target="_blank" class="text-primary font-label">/p/{{ $page->slug }}</a></td>
              <td class="px-4 py-3">{{ $page->show_in_menu ? 'হ্যাঁ' : 'না' }}</td>
              <td class="px-4 py-3">
                <span class="rounded-full px-2.5 py-0.5 font-label text-label-sm {{ $page->is_published ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container-high text-on-surface-variant' }}">
                  {{ $page->is_published ? 'প্রকাশিত' : 'খসড়া' }}
                </span>
              </td>
              <td class="px-4 py-3">
                <div class="flex items-center justify-end gap-2">
                  <a href="{{ route('admin.cms.pages.edit', $page) }}" class="inline-flex items-center gap-1 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg px-3 py-1.5 font-label text-label-md">{{ __t('সম্পাদনা') }}</a>
                  <form method="POST" action="{{ route('admin.cms.pages.destroy', $page) }}" onsubmit="return confirm('পেজটি মুছে ফেলবেন?')">
                    @csrf
                    <button class="inline-flex items-center gap-1 bg-error-container text-on-error-container rounded-lg px-3 py-1.5 font-label text-label-md">{{ __t('মুছুন') }}</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" class="px-4 py-8 text-center text-on-surface-variant">{{ __t('এখনো কোনো পেজ নেই — "নতুন পেজ" দিয়ে শুরু করুন।') }}</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    {{ $pages->links() }}
  </div>
@endsection
