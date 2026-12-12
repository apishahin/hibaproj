@extends('layouts.member')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
    <div class="grid sm:grid-cols-3 gap-4">
      @foreach ([
        ['assignment_ind', 'চলমান হস্তান্তর', $handovers->total()],
        ['storefront', 'আমার হাব', $hubs->count()],
        ['pin', 'আজকের যাচাই', \App\Models\Handover::whereDate('verified_at', today())->count()],
      ] as [$icon, $label, $value])
        <div class="bg-surface-container-lowest border border-outline-variant rounded-xl p-5 space-y-1">
          <span class="material-symbols-outlined text-primary">{{ $icon }}</span>
          <div class="font-display text-headline-md text-on-surface tabular-nums">{{ number_format($value) }}</div>
          <div class="font-body text-body-sm text-on-surface-variant">{{ $label }}</div>
        </div>
      @endforeach
    </div>

    <div class="bg-surface-container-low border border-outline-variant rounded-xl p-4 flex gap-3">
      <span class="material-symbols-outlined text-primary">info</span>
      <p class="font-body text-body-sm text-on-surface-variant">গ্রহীতার <strong>PIN</strong> কখনো দেখবেন না বা সংগ্রহ করবেন না — গ্রহীতা মুখে বলবেন, আপনি শুধু যাচাই করবেন।</p>
    </div>

    @if ($handovers->isEmpty())
      <x-empty-state icon="assignment_ind" title="আপনার ডেস্কে কোনো হস্তান্তর নেই" body="আপনার হাবে হস্তান্তর নির্ধারিত হলে এখানে দেখা যাবে।" />
    @else
      <div class="overflow-x-auto bg-surface-container-lowest border border-outline-variant rounded-xl">
        <table class="w-full text-left font-body text-body-sm">
          <thead class="bg-surface-container-low text-on-surface-variant">
            <tr>
              <th class="px-4 py-3">রেফারেন্স</th>
              <th class="px-4 py-3">উপহার</th>
              <th class="px-4 py-3">সময়</th>
              <th class="px-4 py-3">হাব</th>
              <th class="px-4 py-3">অবস্থা</th>
              <th class="px-4 py-3 text-right">কার্যক্রম</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($handovers as $h)
              <tr class="border-t border-outline-variant/60">
                <td class="px-4 py-3 font-label tabular-nums text-on-surface">{{ $h->reference_code }}</td>
                <td class="px-4 py-3">{{ $h->listing->title ?? '—' }}</td>
                <td class="px-4 py-3 tabular-nums">{{ $h->scheduled_at?->isoFormat('D MMM, h:mm A') ?? '—' }}</td>
                <td class="px-4 py-3">{{ $h->hub->name_bn ?? '—' }}</td>
                <td class="px-4 py-3"><x-status-chip :tone="$h->status === 'completed' ? 'success' : 'warning'">{{ $h->statusLabel() }}</x-status-chip></td>
                <td class="px-4 py-3 text-right">
                  <a href="{{ route('handovers.pin', $h) }}" class="inline-flex items-center gap-1 bg-primary text-on-primary rounded-lg px-3 py-1.5 font-label text-label-md">
                    <span class="material-symbols-outlined text-[16px]">pin</span> যাচাই
                  </a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
      <div>{{ $handovers->links() }}</div>
    @endif
  </div>
@endsection
