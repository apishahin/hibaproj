@extends('layouts.public')

@section('content')
<div class="shell py-8 sm:py-12 space-y-8">
  <header class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-primary to-primary-container text-on-primary p-6 sm:p-10">
    <div class="relative max-w-3xl space-y-3">
      <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-3 py-1 font-label text-label-sm"><span class="material-symbols-outlined text-[18px]">diversity_3</span>{{ __t('আমাদের কমিউনিটি') }}</span>
      <h1 class="font-headline text-display-sm sm:text-display-md">{{ __t('হীবার পাশে থাকা মানুষগুলো') }}</h1>
      <p class="font-body text-body-lg text-on-primary/90">{{ __t('অ্যাডমিন, মোডারেটর ও বিভিন্ন এলাকার শুভাকাঙ্ক্ষীরা—যাঁদের সহযোগিতায় প্রতিবেশী সহায়তা এগিয়ে চলে।') }}</p>
    </div>
  </header>

  <form method="GET" action="{{ route('community.directory') }}" class="grid grid-cols-1 sm:grid-cols-[1fr_1fr_auto_auto] gap-3 rounded-2xl border border-outline-variant bg-surface-container-lowest p-4">
    <label class="space-y-1"><span class="block font-label text-label-sm">{{ __t('ক্যাটাগরি') }}</span>
      <select name="category" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
        <option value="">{{ __t('সব ক্যাটাগরি') }}</option>
        @foreach ($categories as $category)<option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>@endforeach
      </select>
    </label>
    <label class="space-y-1"><span class="block font-label text-label-sm">{{ __t('এলাকা') }}</span>
      <select name="area" class="w-full rounded-xl border border-outline-variant bg-surface px-3 py-2.5">
        <option value="">{{ __t('সব এলাকা') }}</option>
        @foreach ($areas as $area)<option value="{{ $area }}" @selected($selectedArea === $area)>{{ $area }}</option>@endforeach
      </select>
    </label>
    <button class="self-end rounded-xl bg-primary text-on-primary px-5 py-2.5 font-label">{{ __t('ফিল্টার') }}</button>
    @if ($selectedCategory || $selectedArea)<a href="{{ route('community.directory') }}" class="self-end rounded-xl border border-outline-variant px-5 py-2.5 text-center font-label text-on-surface">{{ __t('সব দেখুন') }}</a>@endif
  </form>

  @if ($profiles->count())
    <section aria-label="{{ __t('কমিউনিটি প্রোফাইল') }}" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
      @foreach ($profiles as $profile)
        <article class="group overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
          <div class="flex gap-4 p-5">
            @if ($profile->photoUrl())
              <img src="{{ $profile->photoUrl() }}" alt="{{ $profile->name }}" loading="lazy" class="h-24 w-24 shrink-0 rounded-2xl object-cover bg-surface-container">
            @else
              <div aria-hidden="true" class="h-24 w-24 shrink-0 rounded-2xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-headline text-headline-lg">{{ \Illuminate\Support\Str::substr($profile->name, 0, 1) }}</div>
            @endif
            <div class="min-w-0 space-y-1">
              <span class="inline-flex rounded-full bg-primary-fixed px-2.5 py-1 text-primary font-label text-label-sm">{{ $profile->category }}</span>
              <h2 class="font-headline text-title-lg text-on-surface leading-snug">{{ $profile->name }}</h2>
              @if ($profile->title)<p class="font-label text-label-md text-primary">{{ $profile->title }}</p>@endif
              @if ($profile->area)<p class="inline-flex items-center gap-1 font-body text-body-sm text-on-surface-variant"><span class="material-symbols-outlined text-[16px]">location_on</span>{{ $profile->area }}</p>@endif
            </div>
          </div>
          @if ($profile->bio)<p class="px-5 pb-5 font-body text-body-md leading-relaxed text-on-surface-variant">{{ $profile->bio }}</p>@endif
        </article>
      @endforeach
    </section>
    {{ $profiles->links() }}
  @else
    <div class="rounded-2xl border border-dashed border-outline-variant bg-surface-container-lowest p-10 text-center space-y-2">
      <span class="material-symbols-outlined text-4xl text-primary">person_search</span>
      <h2 class="font-headline text-title-lg">{{ __t('এই ফিল্টারে কোনো প্রোফাইল পাওয়া যায়নি') }}</h2>
      <p class="font-body text-body-md text-on-surface-variant">{{ __t('অন্য ক্যাটাগরি বা এলাকা বেছে দেখুন।') }}</p>
    </div>
  @endif
</div>
@endsection
