@extends('layouts.admin')

@section('content')
<div class="space-y-5">
  <header class="space-y-1">
    <h1 class="font-headline text-headline-sm text-on-surface">{{ __t('ক্যাটাগরি ম্যানেজমেন্ট') }}</h1>
    <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নাম, আইকন, ক্রম ও প্রকাশের অবস্থা এক জায়গা থেকে পরিচালনা করুন। ব্যবহৃত ক্যাটাগরি মুছতে না দিয়ে নিষ্ক্রিয় রাখা হয়।') }}</p>
  </header>

  <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
    <h2 class="mb-4 font-headline text-title-md text-on-surface">{{ __t('নতুন ক্যাটাগরি') }}</h2>
    <form method="POST" action="{{ route('admin.categories.store') }}" class="grid gap-3 sm:grid-cols-2 xl:grid-cols-5">
      @csrf
      <label class="grid gap-1 font-label text-label-sm">{{ __t('নাম (বাংলা)') }}<input name="name_bn" required maxlength="60" value="{{ old('name_bn') }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
      <label class="grid gap-1 font-label text-label-sm">{{ __t('নাম (English)') }}<input name="name_en" required maxlength="60" value="{{ old('name_en') }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
      <label class="grid gap-1 font-label text-label-sm">Slug<input name="slug" required maxlength="60" value="{{ old('slug') }}" placeholder="e.g. books" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
      <label class="grid gap-1 font-label text-label-sm">{{ __t('Material icon') }}<input name="icon" maxlength="60" value="{{ old('icon','category') }}" placeholder="category" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
      <div class="flex items-end gap-2"><label class="grid min-w-0 flex-1 gap-1 font-label text-label-sm">{{ __t('ক্রম') }}<input type="number" name="sort_order" min="0" max="999" value="{{ old('sort_order',10) }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label><button class="min-h-11 shrink-0 rounded-lg bg-primary px-4 py-2 font-label text-label-md text-on-primary">{{ __t('যোগ করুন') }}</button></div>
    </form>
    @if($errors->has('slug') || $errors->has('name_bn') || $errors->has('name_en'))<div class="mt-3 text-error text-body-sm">{{ $errors->first('slug') ?: $errors->first('name_bn') ?: $errors->first('name_en') }}</div>@endif
  </section>

  <form method="GET" action="{{ route('admin.categories') }}" class="flex flex-col gap-2 sm:flex-row">
    <label class="sr-only" for="category-search">{{ __t('ক্যাটাগরি খুঁজুন') }}</label>
    <input id="category-search" name="q" value="{{ $search }}" maxlength="80" placeholder="{{ __t('বাংলা বা ইংরেজি নামে খুঁজুন') }}" class="min-h-11 min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface-container-lowest px-4 py-2">
    <button class="min-h-11 rounded-xl bg-primary px-5 py-2 font-label text-label-md text-on-primary">{{ __t('খুঁজুন') }}</button>
    @if($search)<a href="{{ route('admin.categories') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-outline-variant px-4 py-2">{{ __t('সব দেখুন') }}</a>@endif
  </form>

  <div class="flex flex-wrap items-center justify-between gap-2"><h2 class="font-headline text-title-md text-on-surface">{{ __t('ক্যাটাগরির তালিকা') }}</h2><span class="font-body text-body-sm text-on-surface-variant">{{ $categories->count() }} {{ __t('টি') }}</span></div>
  <div class="grid gap-3 xl:grid-cols-2">
    @forelse($categories as $category)
      <article class="min-w-0 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5">
        <div class="flex items-start gap-3">
          <span class="material-symbols-outlined flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-fixed text-primary">{{ $category->icon ?: 'category' }}</span>
          <div class="min-w-0 flex-1"><div class="flex flex-wrap items-center gap-2"><h3 class="break-words font-headline text-title-sm text-on-surface">{{ place($category) }}</h3><x-status-chip :tone="$category->is_active ? 'success' : 'neutral'">{{ $category->is_active ? __t('সক্রিয়') : __t('নিষ্ক্রিয়') }}</x-status-chip></div><p class="break-all font-body text-body-xs text-on-surface-variant">{{ $category->name_en }} · {{ $category->slug }}</p><p class="mt-2 font-body text-body-xs text-on-surface-variant">{{ __t('ক্রম') }} {{ $category->sort_order }} · {{ $category->listings_count }} {{ __t('উপহার') }} · {{ $category->wishes_count }} {{ __t('চাওয়া') }} · {{ $category->stories_count }} {{ __t('গল্প') }}</p></div>
        </div>
        <details class="mt-4 border-t border-outline-variant pt-3">
          <summary class="min-h-10 cursor-pointer inline-flex items-center gap-2 font-label text-label-md text-primary"><span class="material-symbols-outlined text-[18px]">edit</span>{{ __t('সম্পাদনা') }}</summary>
          <form method="POST" action="{{ route('admin.categories.update',$category) }}" class="mt-3 grid gap-3 sm:grid-cols-2">@csrf @method('PUT')
            <label class="grid gap-1 font-label text-label-sm">{{ __t('নাম (বাংলা)') }}<input name="name_bn" required maxlength="60" value="{{ $category->name_bn }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">{{ __t('নাম (English)') }}<input name="name_en" required maxlength="60" value="{{ $category->name_en }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">Slug<input name="slug" required maxlength="60" value="{{ $category->slug }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">{{ __t('Material icon') }}<input name="icon" maxlength="60" value="{{ $category->icon }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <label class="grid gap-1 font-label text-label-sm">{{ __t('ক্রম') }}<input type="number" name="sort_order" min="0" max="999" value="{{ $category->sort_order }}" class="min-h-11 rounded-lg border border-outline-variant bg-surface px-3 py-2"></label>
            <div class="flex flex-wrap items-end gap-2"><button class="min-h-11 rounded-lg bg-primary px-4 py-2 font-label text-label-md text-on-primary">{{ __t('সংরক্ষণ') }}</button></div>
          </form>
        </details>
        <div class="mt-3 flex flex-wrap gap-2 border-t border-outline-variant pt-3">
          <form method="POST" action="{{ route('admin.categories.toggle',$category) }}">@csrf<button class="min-h-10 rounded-lg border border-outline-variant px-3 py-2 font-label text-label-sm">{{ $category->is_active ? __t('নিষ্ক্রিয় করুন') : __t('সক্রিয় করুন') }}</button></form>
          @if(!$category->listings_count && !$category->wishes_count && !$category->stories_count)
            <form method="POST" action="{{ route('admin.categories.destroy',$category) }}" onsubmit="return confirm('{{ __t('এই ক্যাটাগরি স্থায়ীভাবে মুছে ফেলবেন?') }}')">@csrf @method('DELETE')<button class="min-h-10 rounded-lg border border-error px-3 py-2 font-label text-label-sm text-error">{{ __t('মুছুন') }}</button></form>
          @endif
        </div>
      </article>
    @empty <x-empty-state icon="category" title="{{ __t('কোনো ক্যাটাগরি পাওয়া যায়নি') }}" body="{{ __t('অন্য শব্দ দিয়ে খুঁজুন অথবা নতুন ক্যাটাগরি যোগ করুন।') }}" /> @endforelse
  </div>

  <section class="rounded-2xl border border-outline-variant bg-surface-container-lowest p-4 sm:p-5 space-y-3">
    <h2 class="font-headline text-title-md text-on-surface">{{ __t('ফুটার লিংক') }}</h2>
    @forelse($footer as $item)<div class="break-words rounded-xl bg-surface-container p-3"><p class="font-label text-label-md text-on-surface">{{ $item->key }}</p><p class="break-all font-body text-body-sm text-on-surface-variant">{{ json_encode($item->value, JSON_UNESCAPED_UNICODE) }}</p></div>
    @empty<p class="font-body text-body-sm text-on-surface-variant">{{ __t('ফুটার লিংকগুলো ডিফল্ট হিসেবে ব্যবহৃত হচ্ছে। কাস্টম করতে platform_settings-এ') }} <code>footer</code> {{ __t('গ্রুপে কী যোগ করুন।') }}</p>@endforelse
  </section>
</div>
@endsection
