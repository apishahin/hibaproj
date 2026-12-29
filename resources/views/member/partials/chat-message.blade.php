@php
  /** চ্যাটের একটি বার্তা — তাজা পোল ও প্রাথমিক রেন্ডার দুটোতেই একই মার্কআপ */
  $mine = $message->sender_id === auth()->id();
  $displayBody = (string) $message->body;
  if (($hideRequestMethodMetadata ?? false) && $displayBody !== '') {
    $displayBody = preg_replace('/(?:\r?\n){2}পছন্দের উপায়:[^\r\n]*/u', '', $displayBody) ?? $displayBody;
    $displayBody = trim($displayBody);
  }
@endphp
<div class="flex gap-2 {{ $mine ? 'flex-row-reverse' : '' }}" data-message-id="{{ $message->id }}">
  <div class="w-8 h-8 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-label text-label-sm shrink-0">
    {{ mb_substr($message->sender->name ?? '?', 0, 1) }}
  </div>
  <div class="max-w-md rounded-xl border px-3 py-2 space-y-1 {{ $mine ? 'border-primary/20 bg-primary-fixed/50' : 'border-outline-variant/70 bg-surface-container-lowest' }}">
    <p class="font-label text-label-sm {{ $mine ? 'text-primary' : 'text-on-surface-variant' }}">
      {{ $message->sender->name ?? '—' }} • {{ $message->created_at->isoFormat('h:mm A') }}
    </p>
    @if ($message->hasAttachment())
      <a href="{{ $message->attachmentUrl() }}" target="_blank" rel="noopener" class="block group">
        <img src="{{ $message->attachmentThumbUrl() }}" alt="{{ $message->attachment_name ?: 'সংযুক্তি' }}"
             loading="lazy" class="rounded-lg max-h-56 w-auto border border-outline-variant/60 group-hover:opacity-90">
        @if ($message->attachmentKb())
          <span class="block font-body text-[11px] text-on-surface-variant pt-0.5">{{ $message->attachmentKb() }} {{ __t('KB · ছবি') }}</span>
        @endif
      </a>
    @endif
    @if (filled($displayBody))
      <p class="font-body text-body-sm text-on-surface whitespace-pre-line">{{ content_t($displayBody) }}</p>
    @endif
  </div>
</div>
