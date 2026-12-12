@extends('layouts.member')

@section('content')
  <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 space-y-6">

    @if (session('plain_token'))
      <div class="bg-primary-container text-on-primary-container rounded-xl p-4 space-y-2">
        <p class="font-label text-label-lg">{{ __t('আপনার নতুন টোকেন (শুধু এই একবার দেখাবে)') }}</p>
        <code class="block break-all bg-surface-container-lowest text-on-surface rounded-lg px-3 py-2 font-mono text-[12px]">{{ session('plain_token') }}</code>
        <p class="font-body text-body-sm">{{ __t('কপি করে নিরাপদ জায়গায় রাখুন। হারালে নতুন টোকেন बनাতে হবে।') }}</p>
      </div>
    @endif

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-4">
      <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
        <span class="material-symbols-outlined text-primary">key</span> {{ __t('নতুন টোকেন') }}
      </h2>

      <form method="POST" action="{{ route('api.tokens.store') }}" class="space-y-4">
        @csrf
        <x-form.field name="name" label="{{ __t('টোকেনের নাম') }}" required placeholder="{{ __t('যেমন: আমার স্ক্রিপ্ট') }}" />
        <fieldset class="space-y-1.5">
          <legend class="font-label text-label-md text-on-surface">{{ __t('অনুমতি (ability)') }}</legend>
          <div class="grid sm:grid-cols-2 gap-1.5">
            @foreach ($abilities as $ability)
              <label class="flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input type="checkbox" name="abilities[]" value="{{ $ability }}"
                       @checked($ability === 'profile:read') class="w-4 h-4 rounded border-outline text-primary">
                <span class="font-mono text-[12px]">{{ $ability }}</span>
              </label>
            @endforeach
          </div>
        </fieldset>
        <x-form.field name="password" label="{{ __t('আপনার পাসওয়ার্ড (নিশ্চিতকরণ)') }}" type="password" required hint="{{ __t('টোকেন তৈরি করতে পাসওয়ার্ড লাগবে') }}" />
        <button class="inline-flex items-center gap-2 bg-primary hover:bg-primary-hover text-on-primary rounded-xl px-5 py-2.5 font-label text-label-lg">
          <span class="material-symbols-outlined text-[18px]">add</span> {{ __t('টোকেন তৈরি করুন') }}
        </button>
      </form>
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface">{{ __t('আমার টোকেন') }}</h2>
      @forelse ($tokens as $token)
        <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-container-low rounded-xl px-4 py-3">
          <div>
            <p class="font-label text-label-lg text-on-surface">{{ content_t($token->name) }}</p>
            <p class="font-body text-body-sm text-on-surface-variant">
              {{ implode(', ', $token->abilities ?? []) }} • তৈরি {{ $token->created_at->isoFormat('D MMM YYYY') }}
              @if ($token->last_used_at) • শেষ ব্যবহার {{ $token->last_used_at->locale(app()->getLocale())->diffForHumans() }} @endif
            </p>
          </div>
          <form method="POST" action="{{ route('api.tokens.destroy', $token->id) }}" onsubmit="return confirm('টোকেনটি বাতিল করবেন?')">
            @csrf
            <button class="inline-flex items-center gap-1 bg-error-container text-on-error-container rounded-lg px-3 py-1.5 font-label text-label-md">{{ __t('বাতিল') }}</button>
          </form>
        </div>
      @empty
        <p class="font-body text-body-md text-on-surface-variant">{{ __t('এখনো কোনো টোকেন নেই।') }}</p>
      @endforelse
    </section>

    <section class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-2">
      <h2 class="font-headline text-title-sm text-on-surface">{{ __t('কীভাবে ব্যবহার করবেন') }}</h2>
      <p class="font-body text-body-sm text-on-surface-variant">{{ __t('টোকেন হেডারে দিয়ে API কল করুন') }}</p>
      <pre class="bg-surface-container-low rounded-lg p-3 overflow-x-auto font-mono text-[12px] text-on-surface">curl {{ url('/api/v1/me') }} \
  -H "Authorization: Bearer YOUR_TOKEN" \
  -H "Accept: application/json"</pre>
      <ul class="font-body text-body-sm text-on-surface-variant list-disc pl-5">
        <li><span class="font-mono text-[12px]">GET /api/v1/me</span> {{ __t('নিজের প্রোফাইল') }}</li>
        <li><span class="font-mono text-[12px]">GET /api/v1/listings</span> {{ __t('অনুমোদিত উপহার (q, category, per_page)') }}</li>
        <li><span class="font-mono text-[12px]">GET /api/v1/listings/{id}</span> {{ __t('একটি উপহারের বিস্তারিত') }}</li>
      </ul>
    </section>
  </div>
@endsection
