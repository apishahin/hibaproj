@extends('layouts.admin')

@section('content')
  <div class="space-y-6">
    <div class="grid sm:grid-cols-3 gap-4">
      @foreach ([['সবুজ যাচাইকৃত', $totals['completed'], 'payments'], ['অপেক্ষমাণ', $totals['pending'], 'hourglass_top'], ['মোট লেনদেন', $totals['count'], 'receipt_long']] as [$label, $value, $icon])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ is_numeric($value) ? number_format((float) $value) : $value }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </div>
      @endforeach
    </div>

    <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
      <table class="w-full text-left font-body text-body-sm">
        <thead class="bg-surface-container-low text-on-surface-variant">
          <tr><th class="px-4 py-3">লেনদেন</th><th class="px-4 py-3">সহযোগী</th><th class="px-4 py-3">গেটওয়ে</th><th class="px-4 py-3">পরিমাণ</th><th class="px-4 py-3">অবস্থা</th><th class="px-4 py-3 text-right">কার্যক্রম</th></tr>
        </thead>
        <tbody>
          @foreach ($donations as $donation)
            <tr class="border-t border-outline-variant/60">
              <td class="px-4 py-3 font-label tabular-nums">{{ $donation->transaction_id }}<br><span class="text-on-surface-variant text-body-xs">{{ $donation->created_at->isoFormat('D MMM YYYY') }}</span></td>
              <td class="px-4 py-3">{{ $donation->is_anonymous ? 'নাম গোপন' : ($donation->user->name ?? '—') }}</td>
              <td class="px-4 py-3">{{ $donation->gateway }}</td>
              <td class="px-4 py-3 tabular-nums">৳ {{ number_format((float) $donation->amount) }}</td>
              <td class="px-4 py-3"><x-status-chip :tone="$donation->status === 'completed' ? 'success' : 'warning'">{{ $donation->status }}</x-status-chip></td>
              <td class="px-4 py-3 text-right">
                @if ($donation->status !== 'completed')
                  <form method="POST" action="{{ route('admin.donations.verify', $donation) }}">
                    @csrf
                    <button class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">যাচাই করুন</button>
                  </form>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
    <div>{{ $donations->links() }}</div>
  </div>
@endsection
