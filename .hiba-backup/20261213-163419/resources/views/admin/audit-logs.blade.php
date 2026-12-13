@extends('layouts.admin')

@section('content')
  <div class="space-y-4">
    <div class="bg-primary-fixed border border-primary/20 rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">verified_user</span>
      <p class="font-body text-body-sm text-on-primary-fixed">{{ __t('প্রতিটি লগে আগের লগের হ্যাশ সংরক্ষিত থাকে — তাই লেজার পরিবর্তন করা সম্ভব নয় (hash-chain)।') }}</p>
    </div>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3">{{ __t('সময়') }}</th><th class="px-4 py-3">{{ __t('কার্যক্রম') }}</th><th class="px-4 py-3">{{ __t('ব্যবহারকারী') }}</th><th class="px-4 py-3">{{ __t('টার্গেট') }}</th><th class="px-4 py-3">IP</th></tr>
        </thead>
        <tbody>
          @foreach ($logs as $log)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 tabular-nums text-on-surface-variant">{{ $log->created_at->isoFormat('D MMM, HH:mm') }}</td>
              <td class="px-4 py-3 font-label text-on-surface">{{ $log->action }}</td>
              <td class="px-4 py-3">{{ $log->actor->name ?? 'সিস্টেম' }}<br><span class="text-on-surface-variant text-body-xs">{{ $log->actor_role ?? '—' }}</span></td>
              <td class="px-4 py-3">{{ class_basename($log->target_type ?? '—') }}<span class="text-on-surface-variant">#{{ $log->target_id }}</span></td>
              <td class="px-4 py-3 tabular-nums">{{ $log->ip_address ?? '—' }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div>{{ $logs->links() }}</div>
  </div>
@endsection
