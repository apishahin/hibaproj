{{--
  v22 — হেডারের “বার্তা” আইকন।
  · অপঠিত বার্তার সংখ্যা সাথে সাথে দেখা যায় (প্রথমে সার্ভার থেকে, পরে ৩০ সেকেন্ডে একবার হালকা চেক)
  · ডেস্কটপ, ট্যাব ও মোবাইল — সব জায়গায় একই বাটন দেখায়
  · চাপলে “বার্তা” কেন্দ্র (/messages) — সব হস্তান্তরের আলাপ এক তালিকায়
--}}
@auth
  @php
    $msgCounts = \App\Http\Controllers\MessageController::counts(auth()->user());
    $msgTotal = (int) ($msgCounts['messages'] ?? 0);
    $isOnMessages = request()->routeIs('messages.index') || request()->routeIs('handovers.show');
    $msgTitle = $msgTotal > 0
      ? \App\Support\Locale::number($msgTotal).__t(__t('টি নতুন বার্তা'))
      : __t(__t('বার্তা'));
  @endphp

  <button type="button" id="hiba-messages-btn" data-chat-dock-open
     data-messages-button data-unread-url="{{ route('messages.unread') }}" data-has-count="{{ $msgTotal > 0 ? '1' : '0' }}"
     onclick="window.dispatchEvent(new CustomEvent('hiba-open-chat'))"
     aria-label="{{ $msgTitle }}" title="{{ $msgTitle }}"
     class="relative inline-flex items-center justify-center w-10 h-10 rounded-xl border {{ $isOnMessages ? 'border-primary text-primary bg-primary-fixed/40' : 'border-outline-variant text-on-surface-variant hover:bg-surface-container' }} focus-visible:ring-2 focus-visible:ring-primary focus-visible:outline-none">
    <span class="material-symbols-outlined text-[22px]">forum</span>
    <span data-messages-count
          class="{{ $msgTotal > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-error text-on-error font-label text-[11px] leading-[18px] text-center">
      {{ $msgTotal > 99 ? '৯৯+' : \App\Support\Locale::number($msgTotal) }}
    </span>
  </button>
@endauth
