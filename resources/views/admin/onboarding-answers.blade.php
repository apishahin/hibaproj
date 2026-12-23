@extends('layouts.admin')

@section('content')
  <div class="max-w-4xl space-y-5">
    <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1 text-primary font-label text-label-md hover:underline">
      <span class="material-symbols-outlined text-[18px]">arrow_back</span>{{ __t('সদস্য তালিকায় ফিরুন') }}
    </a>

    <div class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5">
      <h1 class="font-headline text-title-lg text-on-surface">{{ content_t($member->name) }}</h1>
      <p class="font-body text-body-sm text-on-surface-variant">{{ $member->phone ?: $member->email }} · ID {{ $member->id }}</p>
      <p class="mt-2 font-body text-body-sm text-on-surface-variant">{{ __t('এখানকার উত্তরগুলো ব্যক্তিগত profile data। এগুলো public profile বা সদস্য তালিকায় দেখানো হয় না।') }}</p>
    </div>

    @if ($errors->any())
      <div class="rounded-xl border border-error/30 bg-error/5 p-4 font-body text-body-sm text-error" role="alert">
        <ul class="list-disc pl-5 space-y-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.users.onboarding-answers.update', $member) }}" class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 sm:p-6 space-y-5">
      @csrf
      @method('PUT')

      <h2 class="font-headline text-title-md text-on-surface">{{ __t('সংরক্ষিত onboarding উত্তর') }}</h2>
      <div class="space-y-4">
        @forelse ($fields as $field)
          @php($value = old('custom_fields.'.$field['key'], data_get($answers, $field['key'], '')))
          @php($errorKey = 'custom_fields.'.$field['key'])
          <div class="rounded-xl border border-outline-variant/70 p-4 space-y-2">
            <div class="flex flex-wrap items-center gap-2">
              <label for="answer_{{ $field['key'] }}" class="font-label text-label-md text-on-surface">{{ $field['label'] }}</label>
              @unless($field['enabled'])<span class="rounded-full bg-surface-container px-2 py-0.5 text-[11px] text-on-surface-variant">{{ __t('onboarding-এ বন্ধ') }}</span>@endunless
              <span class="font-mono text-[11px] text-on-surface-variant">{{ $field['type'] }}</span>
            </div>
            @if ($field['type'] === 'checkbox')
              <label class="inline-flex items-center gap-2 font-body text-body-sm text-on-surface">
                <input id="answer_{{ $field['key'] }}" type="checkbox" name="custom_fields[{{ $field['key'] }}]" value="1" @checked((bool) $value) class="w-4 h-4 rounded border-outline text-primary">{{ __t('নির্বাচিত') }}
              </label>
            @elseif ($field['type'] === 'textarea')
              <textarea id="answer_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" rows="3" maxlength="3000" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ $value }}</textarea>
            @elseif ($field['type'] === 'select')
              <select id="answer_{{ $field['key'] }}" name="custom_fields[{{ $field['key'] }}]" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
                <option value="">{{ __t('— ফাঁকা —') }}</option>
                @foreach ($field['options'] as $option)<option value="{{ $option }}" @selected((string) $value === $option)>{{ $option }}</option>@endforeach
              </select>
            @else
              <input id="answer_{{ $field['key'] }}" type="{{ in_array($field['type'], ['number', 'date'], true) ? $field['type'] : 'text' }}" name="custom_fields[{{ $field['key'] }}]" value="{{ $value }}" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            @endif
            @error($errorKey)<p class="text-error font-body text-body-sm">{{ $message }}</p>@enderror
          </div>
        @empty
          <p class="rounded-xl border border-dashed border-outline-variant p-4 font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো কাস্টম ফিল্ড কনফিগার করা হয়নি।') }}</p>
        @endforelse
      </div>

      <label class="flex items-start gap-2 rounded-xl border border-outline-variant p-4 font-body text-body-sm text-on-surface">
        <input type="checkbox" name="charter_accepted" value="1" @checked(old('charter_accepted', data_get($answers, '_community_charter_accepted', false))) class="mt-0.5 w-4 h-4 rounded border-outline text-primary">
        {{ __t('সদস্য কমিউনিটি সনদে সম্মতি দিয়েছেন') }}
      </label>

      @if (count($orphanAnswers))
        <details class="rounded-xl border border-outline-variant p-4">
          <summary class="cursor-pointer font-label text-label-md text-on-surface">{{ __t('সরানো ফিল্ডের সংরক্ষিত উত্তর') }} ({{ count($orphanAnswers) }})</summary>
          <div class="mt-3 space-y-3">
            @foreach ($orphanAnswers as $key => $value)
              <div class="space-y-1">
                <label for="legacy_{{ $loop->index }}" class="font-mono text-[11px] text-on-surface-variant">{{ $key }}</label>
                <textarea id="legacy_{{ $loop->index }}" name="legacy_answers[{{ $key }}]" rows="2" maxlength="3000" class="w-full rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">{{ old('legacy_answers.'.$key, is_scalar($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE)) }}</textarea>
              </div>
            @endforeach
          </div>
        </details>
      @endif

      <button type="submit" class="inline-flex min-h-11 items-center gap-2 rounded-xl bg-primary px-5 py-2.5 font-label text-label-lg text-on-primary">
        <span class="material-symbols-outlined text-[18px]">save</span>{{ __t('উত্তর সংরক্ষণ') }}
      </button>
    </form>
  </div>
@endsection
