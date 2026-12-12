@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">palette</span>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('সব রঙ DESIGN.md থেকেই আসে — পরিবর্তন করতে') }} <code>resources/css/app.css</code> {{ __t('এর') }} <code>@theme</code> {{ __t('ব্লক সম্পাদনা করুন। নিচে বর্তমান pallet দেখানো হচ্ছে।') }}</p>
    </div>

    <section class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
      @foreach ($palette as $name => $hex)
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl overflow-hidden">
          <div class="h-16" style="background-color: {{ $hex }}"></div>
          <div class="p-3">
            <p class="font-label text-label-md text-on-surface">{{ $name }}</p>
            <p class="font-body text-body-sm text-on-surface-variant tabular-nums">{{ $hex }}</p>
          </div>
        </div>
      @endforeach
    </section>
  </div>
@endsection
