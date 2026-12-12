@extends('layouts.public')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

    <div class="flex flex-wrap items-end justify-between gap-4">
      <div class="space-y-1">
        <h1 class="font-headline text-headline-lg text-on-surface">{{ __t('কমিউনিটি উইশলিস্ট') }}</h1>
        <p class="font-bilingual text-bilingual-hint text-on-surface-variant">{{ __t('Community Wishlist • প্রতিবেশীর মর্যাদাপূর্ণ চাওয়া') }}</p>
      </div>
      <a href="{{ route('wishes.create') }}" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
        <span class="material-symbols-outlined">edit_note</span> {{ __t('প্রথম চাওয়া জানান') }}
      </a>
    </div>

    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">verified_user</span>
      <p class="font-body text-body-sm text-on-primary-fixed">
        <strong>{{ __t('মর্যাদাপূর্ণ চাওয়া') }}</strong> {{ __t('মানে সম্মানের সাথে প্রয়োজনীয় জিনিসটি প্রতিবেশীর কাছে জানানো; আপনার পূর্ণ নাম, ফোন নম্বর ও সঠিক ঠিকানা সম্পূর্ণ গোপন থাকে।') }}
      </p>
    </div>

    <div class="flex flex-wrap items-center gap-2">
      @php $u = request('urgency'); @endphp
      @foreach ([['', 'apps', __t('সব')], ['urgent', 'bolt', __t('জরুরি')], ['medical', 'medical_services', __t('চিকিৎসা')]] as [$val, $icon, $label])
        <a href="{{ route('wishes.index', array_filter(['urgency' => $val ?: null, 'category' => request('category')])) }}"
           class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 font-label text-label-md border {{ (string) $u === $val ? 'bg-primary text-on-primary border-primary' : 'bg-surface-container-lowest text-on-surface-variant border-outline-variant hover:bg-surface-container' }}">
          <span class="material-symbols-outlined text-[16px]">{{ $icon }}</span> {{ $label }}
        </a>
      @endforeach
      <span class="ml-auto font-body text-body-sm text-on-surface-variant tabular-nums">{{ __t('মোট') }} <strong class="text-on-surface">{{ $wishes->total() }}</strong> {{ __t('টি চাওয়া সক্রিয়') }}</span>
    </div>

    @if ($wishes->isEmpty())
      <x-empty-state icon="edit_note" title="{{ __t('এখনো কোনো চাওয়া নেই') }}" body="প্রথম চাওয়াটি আপনিই জানাতে পারেন — আপনার পরিচয় গোপন থাকবে।"
                     :action="route('wishes.create')" action-label="{{ __t('চাওয়া জানান') }}" />
    @else
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($wishes as $wish)
          @php
            $tone = match ($wish->urgency) { 'medical' => 'danger', 'urgent' => 'warning', default => 'neutral' };
            $icon = match ($wish->urgency) { 'medical' => 'medical_services', 'urgent' => 'bolt', default => 'favorite' };
          @endphp
          <article class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 flex flex-col gap-3 h-full">
            <div class="flex items-center justify-between gap-2">
              <x-status-chip :tone="$tone" :icon="$icon">{{ $wish->urgencyLabel() }}</x-status-chip>
              <span class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $wish->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
            </div>
            <h2 class="font-headline text-title-md text-on-surface">
              <a href="{{ route('wishes.show', $wish) }}" class="hover:text-primary">{{ content_t($wish->title) }}</a>
            </h2>
            <p class="font-body text-body-sm text-on-surface-variant line-clamp-3">{{ content_t($wish->story) }}</p>
            <div class="mt-auto pt-3 border-t border-outline-variant flex items-center justify-between gap-2 font-body text-body-sm text-on-surface-variant">
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">location_on</span>{{ place($wish->district, 'ঢাকা') }}</span>
              <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">lock</span>{{ $wish->displayName() }}</span>
            </div>
            <a href="{{ route('wishes.show', $wish) }}" class="w-full inline-flex items-center justify-center gap-1.5 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-4 py-2.5 font-label text-label-lg">
              <span class="material-symbols-outlined">volunteer_activism</span> {{ __t('সহায়তা করুন') }}
            </a>
          </article>
        @endforeach
      </div>
      <div>{{ $wishes->links() }}</div>
    @endif
  </div>
@endsection
