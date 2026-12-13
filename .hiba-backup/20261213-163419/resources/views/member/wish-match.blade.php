@extends('layouts.member')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h1 class="font-headline text-title-md text-on-surface">{{ content_t($listing->title) }}</h1>
        <x-status-chip tone="warning" icon="schedule">{{ $listing->statusLabel() }}</x-status-chip>
      </div>
      <p class="font-body text-body-sm text-on-surface-variant">{{ content_t($listing->description) }}</p>
      <div class="flex flex-wrap gap-2 font-body text-body-sm text-on-surface-variant">
        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">category</span>{{ place($listing->category, '—') }}</span>
        <span class="inline-flex items-center gap-1"><span class="material-symbols-outlined text-[16px] text-primary">location_on</span>{{ place($listing->district, '—') }}</span>
      </div>
    </section>

    <form method="POST" action="{{ route('matches.accept', $listing) }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-5">
      @csrf
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('কোন চাওয়াটি পূরণ করবেন?') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('নিচের তালিকা থেকে বেছে নিন — গ্রহীতার পরিচয় গোপন থাকবে, সমন্বয় হবে মধ্যস্থতাকারীর মাধ্যমে।') }}</p>

      <div class="space-y-2">
        @forelse ($wishes as $wish)
          <label class="flex items-start gap-3 border border-outline-variant rounded-xl px-4 py-3 cursor-pointer has-[:checked]:border-primary has-[:checked]:bg-primary-fixed">
            <input type="radio" name="wish_id" value="{{ $wish->id }}" required class="mt-1 w-4 h-4 text-primary">
            <span class="space-y-0.5">
              <span class="block font-label text-label-lg text-on-surface">{{ content_t($wish->title) }}</span>
              <span class="block font-body text-body-sm text-on-surface-variant">{{ \Illuminate\Support\Str::limit($wish->story, 110) }}</span>
              <span class="block font-body text-body-xs text-on-surface-variant">{{ $wish->urgencyLabel() }} • {{ place($wish->district, 'এলাকা নেই') }} • {{ $wish->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
            </span>
          </label>
        @empty
          <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এই মুহূর্তে মিলে যাওয়া কোনো খোলা চাওয়া নেই।') }}</p>
        @endforelse
      </div>

      <x-form.field name="safe_hub_id" label="{{ __t('হস্তান্তরের সেফ হাব') }}" type="select" required>
        @foreach (\App\Models\SafeHub::active()->get() as $hub)
          <option value="{{ $hub->id }}">{{ place($hub) }}</option>
        @endforeach
      </x-form.field>

      <div class="flex flex-wrap gap-3">
        <button type="submit" class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">handshake</span> {{ __t('ম্যাচ গ্রহণ করুন') }}
        </button>
        <a href="{{ route('handovers.index') }}" class="inline-flex items-center gap-2 bg-surface-container text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">{{ __t('আমার হস্তান্তর') }}</a>
      </div>
    </form>
  </div>
@endsection
