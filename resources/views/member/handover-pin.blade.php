@extends('layouts.member')

@section('content')
  <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="text-center space-y-2">
      <div class="w-16 h-16 mx-auto rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
        <span class="material-symbols-outlined" style="font-size:32px;">pin</span>
      </div>
      <h1 class="font-headline text-headline-md text-on-surface">{{ __t('হস্তান্তর যাচাই') }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('রেফারেন্স') }} {{ $handover->reference_code }} • {{ $handover->place_type === 'custom_public' ? $handover->custom_place_name : place($handover->hub, 'সেফ হাব') }}</p>
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-5 space-y-3 font-body text-body-sm text-on-surface-variant">
      <p class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">info</span>
        {{ __t('উপহার গ্রহীতা তাঁর অ্যাকাউন্টে ৬-সংখ্যার PIN দেখতে পান। দাতা বা মধ্যস্থতাকারী সেই PIN গ্রহীতা/হাব থেকে শুনে এখানে যাচাই করেন।') }}</p>
      <p class="flex gap-2"><span class="material-symbols-outlined text-primary text-[18px]">lock</span>
        {{ __t('PIN কখনোই গ্রহীতাকে দেখানো হয় না, আর ভুল ৫ বারের পর যাচাই বন্ধ হয়ে যায়।') }}</p>
    </div>

    @if ($isVerifier)
      <form method="POST" action="{{ route('handovers.pin.verify', $handover) }}" class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        @csrf
        <label for="pin" class="block font-label text-label-md text-on-surface">{{ __t('৬-সংখ্যার PIN') }}</label>
        <input id="pin" name="pin" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" required autocomplete="one-time-code"
               class="w-full text-center tracking-[0.6em] font-display text-headline-lg tabular-nums rounded-xl border border-outline-variant bg-surface px-4 py-3 focus:border-primary focus:ring-2 focus:ring-primary/20"
               placeholder="••••••">
        @error('pin')<p class="font-body text-body-sm text-error">{{ $message }}</p>@enderror
        <button type="submit" class="w-full bg-primary hover:bg-primary-hover text-on-primary rounded-xl py-3 font-label text-label-lg">
          {{ __t('যাচাই সম্পন্ন করুন') }}
        </button>
      </form>
    @else
      <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-6 space-y-4">
        <p class="font-label text-label-md text-on-surface inline-flex items-center gap-2">
          <span class="material-symbols-outlined text-primary">key</span> {{ __t('আপনার যাচাই কোড') }}
        </p>
        @php($pinDigits = str_replace(' ', '', (string) $handover->pin_plain))
        @if ($pinDigits !== '')
          <div class="flex justify-center gap-2" role="group" aria-label="{{ __t('৬ সংখ্যার PIN') }}">
            @foreach (str_split($pinDigits) as $digit)
              <span class="w-11 h-14 grid place-items-center rounded-lg bg-primary-fixed text-on-primary-fixed font-display text-title-lg tabular-nums">{{ $digit }}</span>
            @endforeach
          </div>
          <p class="font-body text-body-sm text-on-surface-variant text-center">
            {{ __t('হস্তান্তরের সময় এই ৬ সংখ্যাটি দাতা বা মধ্যস্থতাকারীকে জানান। অন্য কোথাও শেয়ার করবেন না।') }}
          </p>
        @else
          <p class="font-body text-body-md text-on-surface">
            {{ __t('এই হস্তান্তরের PIN শুধু আপনার কাছে সংরক্ষিত আছে। হস্তান্তরের সময় দাতা/মধ্যস্থতাকারী নম্বরটি বলবেন, আপনি মিলিয়ে দিন।') }}
          </p>
        @endif
        <div class="bg-secondary-container/40 border border-secondary/20 rounded-xl p-4">
          <p class="font-body text-body-sm text-on-surface">
            <strong class="font-label">{{ __t('মনে রাখুন') }}</strong> {{ __t('PIN কখনো টাকার বিনিময়ে দেবেন না, কারো সাথে শেয়ার করবেন না। হস্তান্তর সম্মত প্রকাশ্য সেফ হাব বা কাস্টম পাবলিক স্থানে সম্পন্ন করুন।') }}
          </p>
        </div>
        <a href="{{ route('handovers.show', $handover) }}"
           class="inline-flex items-center gap-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined">arrow_back</span> {{ __t('হস্তান্তরে ফিরুন') }}
        </a>
      </div>
    @endif

  </div>
@endsection
