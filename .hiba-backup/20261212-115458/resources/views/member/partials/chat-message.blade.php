@php
  /** চ্যাটের একটি বার্তা — তাজা পোল ও প্রাথমিক রেন্ডার দুটোতেই একই মার্কআপ */
  $mine = $message->sender_id === auth()->id();
@endphp
<div class="flex gap-2 {{ $mine ? 'flex-row-reverse' : '' }}" data-message-id="{{ $message->id }}">
  <div class="w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label text-label-sm shrink-0">
    {{ mb_substr($message->sender->name ?? '?', 0, 1) }}
  </div>
  <div class="max-w-md bg-surface-container rounded-xl px-3 py-2 space-y-1">
    <p class="font-label text-label-sm text-on-surface-variant">
      {{ $message->sender->name ?? '—' }} • {{ $message->created_at->isoFormat('h:mm A') }}
    </p>
    <p class="font-body text-body-sm text-on-surface whitespace-pre-line">{{ $message->body }}</p>
  </div>
</div>
