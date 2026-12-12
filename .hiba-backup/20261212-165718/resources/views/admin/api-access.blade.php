@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3">
      <div>
        <h1 class="font-headline text-headline-md text-on-surface font-bold">{{ __t('API অ্যাক্সেস টোকেন') }}</h1>
        <p class="font-body text-body-sm text-on-surface-variant">
          {{ __t('সদস্য ও সহযোগী অ্যাপ টোকেন দিয়ে হীবার ডেটা পড়তে পারে। টোকেন তৈরি করে সদস্য নিজেই') }}
          <a href="{{ url('/settings/api-tokens') }}" class="text-primary hover:underline">{{ __t('সেটিংস → API টোকেন') }}</a> {{ __t('পেজ থেকে।') }}
        </p>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <x-status-chip :tone="$apiEnabled ? 'success' : 'warning'" :icon="$apiEnabled ? 'check_circle' : 'warning'">
          {{ $apiEnabled ? 'API চালু' : 'API বন্ধ' }}
        </x-status-chip>
        @if (! $apiEnabled)
          <a href="{{ route('admin.settings.group', 'features') }}"
             class="inline-flex items-center gap-1.5 rounded-xl border border-outline-variant px-4 py-2 font-label text-label-md hover:bg-surface-container">
            <span class="material-symbols-outlined text-[18px]">toggle_on</span> {{ __t('চালু করুন') }}
          </a>
        @endif
      </div>
    </div>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
        <span class="material-symbols-outlined text-primary text-[20px]">api</span> {{ __t('যে এন্ডপয়েন্টগুলো এখন কাজ করে') }}
      </h2>
      <ul class="space-y-1.5 font-body text-body-sm">
        @foreach ([
          ['GET', '/api/v1/me', __t('নিজের প্রোফাইল')],
          ['GET', '/api/v1/listings', __t('অনুমোদিত উপহারের তালিকা')],
          ['GET', '/api/v1/listings/{id}', __t('একটি উপহারের বিস্তারিত')],
        ] as [$method, $path, $note])
          <li class="flex flex-wrap items-center gap-2 rounded-lg bg-surface-container-low px-3 py-2">
            <span class="rounded-md bg-primary text-on-primary px-2 py-0.5 font-mono text-[11px]">{{ $method }}</span>
            <code class="font-mono text-[12px] text-on-surface">{{ $path }}</code>
            <span class="text-on-surface-variant">— {{ $note }}</span>
          </li>
        @endforeach
      </ul>
      <p class="font-body text-[12px] text-on-surface-variant">
        <span class="material-symbols-outlined text-[14px] align-middle">info</span>
        {{ __t('অনুরোধের হেডারে') }} <code class="font-mono">{{ __t('Authorization: Bearer &lt;টোকেন&gt') }}</code> {{ __t('দিতে হবে। টোকেনের অনুমতি (ability)') }} {{ implode(', ', $scopes) }}।
      </p>
    </section>

    <section class="rounded-xl border border-outline-variant bg-surface-container-lowest p-5 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <h2 class="font-headline text-title-md text-on-surface font-bold inline-flex items-center gap-1.5">
          <span class="material-symbols-outlined text-primary text-[20px]">key</span> {{ __t('তৈরি করা টোকেন') }}
        </h2>
        <span class="font-body text-body-sm text-on-surface-variant">{{ \App\Support\Locale::number($tokens->count()) }}{{ __t('টি') }}</span>
      </div>

      @if ($tokens->isEmpty())
        <x-empty-state icon="key_off" title="{{ __t('কোনো টোকেন নেই') }}" body="সদস্যরা নিজেদের API টোকেন তৈরি করলে সেগুলো এখানে দেখা যাবে।" />
      @else
        <div class="overflow-x-auto">
          <table class="w-full font-body text-body-sm">
            <thead>
              <tr class="text-left text-on-surface-variant border-b border-outline-variant">
                <th class="py-2 pr-3 font-label">{{ __t('নাম') }}</th>
                <th class="py-2 pr-3 font-label">{{ __t('মালিক') }}</th>
                <th class="py-2 pr-3 font-label">{{ __t('অনুমতি') }}</th>
                <th class="py-2 pr-3 font-label">{{ __t('শেষ ব্যবহার') }}</th>
                <th class="py-2 font-label">{{ __t('তৈরি') }}</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($tokens as $token)
                <tr class="border-b border-outline-variant/50 last:border-0">
                  <td class="py-2 pr-3 text-on-surface">{{ content_t($token->name) }}</td>
                  <td class="py-2 pr-3 text-on-surface-variant">{{ $token->tokenable->name ?? '—' }}</td>
                  <td class="py-2 pr-3 text-on-surface-variant">
                    <span class="font-mono text-[11px]">{{ implode(', ', (array) $token->abilities) }}</span>
                  </td>
                  <td class="py-2 pr-3 text-on-surface-variant">
                    {{ $token->last_used_at ? $token->last_used_at->locale(app()->getLocale())->diffForHumans() : 'এখনো নয়' }}
                  </td>
                  <td class="py-2 text-on-surface-variant">{{ $token->created_at?->isoFormat('D MMM YYYY') }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </section>
  </div>
@endsection
