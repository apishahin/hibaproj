      <section class="scroll-mt-24 overflow-hidden rounded-2xl border border-outline-variant bg-surface-container-lowest p-3 shadow-sm sm:p-4" id="chat-box-card">
        <div class="mb-3 flex items-center justify-between gap-3">
          <h2 class="font-headline text-title-md text-on-surface inline-flex items-center gap-2">
            <span class="material-symbols-outlined text-primary">forum</span> {{ __t('সমন্বয় চ্যাট') }}
          </h2>
          @if (in_array(auth()->id(), [$handover->donor_id, $handover->recipient_id], true))
            <div class="inline-flex shrink-0 items-center gap-3">
              <span data-chat-presence
                    data-online-label="{{ __t('অনলাইনে') }}"
                    data-last-seen-prefix="{{ __t('শেষ দেখা ') }}"
                    data-never-seen-label="{{ __t('এখনো চ্যাটে সক্রিয় হননি') }}"
                    data-checking-label="{{ __t('অবস্থা দেখা হচ্ছে…') }}"
                    class="inline-flex items-center gap-1.5 font-body text-[11px] text-on-surface-variant" role="status" aria-live="polite">
                <span data-presence-dot class="h-2 w-2 rounded-full bg-on-surface-variant"></span>
                <span data-presence-text>{{ __t('অবস্থা দেখা হচ্ছে…') }}</span>
              </span>
              <button type="button" data-chat-sound-toggle aria-pressed="true"
                      data-sound-on-label="{{ __t('চ্যাটের শব্দ চালু') }}"
                      data-sound-off-label="{{ __t('চ্যাটের শব্দ বন্ধ') }}"
                      class="inline-flex min-h-8 items-center gap-1 rounded-full border border-outline-variant px-2.5 font-body text-[11px] text-on-surface-variant hover:bg-surface-container"
                      title="{{ __t('চ্যাটের শব্দ চালু/বন্ধ') }}">
                <span data-chat-sound-icon class="material-symbols-outlined text-[16px]">volume_up</span>
                <span data-chat-sound-label>{{ __t('শব্দ চালু') }}</span>
              </button>
            </div>
          @endif
        </div>
        {{-- v20 — লাইভ চ্যাট: ৩ সেকেন্ডে নতুন বার্তা/টাইপিং অবস্থা দেখা যায়, পেজ রিফ্রেশ লাগে না --}}
        <div id="chat-box" class="h-72 space-y-3 overflow-y-auto rounded-xl bg-surface-container-low p-3 pr-1 sm:h-80 sm:p-4"
             data-chat-endpoint="{{ route('handovers.messages.feed', $handover) }}"
             data-typing-endpoint="{{ route('handovers.typing', $handover) }}"
             data-counterpart-name="{{ auth()->id() === $handover->donor_id ? $handover->recipient->name : $handover->donor->name }}"
             data-typing-suffix="{{ __t('লিখছেন…') }}"
             data-read-url="{{ route('handovers.messages.read', $handover) }}"
             data-chat-last="{{ $handover->messages->max('id') ?? 0 }}"
             data-workflow-state="{{ $handoverWorkflowState }}">
          @php
            $legacyRequestBody = (string) $handover->coordination_note;
            $legacyRequestBody = preg_replace('/(?:\r?\n){2}পছন্দের উপায়:[^\r\n]*/u', '', $legacyRequestBody) ?? $legacyRequestBody;
          @endphp
          @if ($handover->messages->isEmpty() && filled(trim($legacyRequestBody)))
            <div class="rounded-xl bg-surface-container text-on-surface rounded-xl px-3 py-2 whitespace-pre-line break-words font-body text-body-sm">{{ content_t(trim($legacyRequestBody)) }}</div>
          @endif
          @forelse ($handover->messages as $message)
            @include('member.partials.chat-message', [
              'message' => $message,
              'hideRequestMethodMetadata' => $message->id === $initialRequestMessageId,
            ])
          @empty
            @if (! filled(trim($legacyRequestBody)))
              <p class="font-body text-body-sm text-on-surface-variant" data-chat-empty>{{ __t('এখনো কোনো বার্তা নেই — প্রথম বার্তাটি আপনিই পাঠান।') }}</p>
            @endif
          @endforelse

        </div>
        <p data-chat-typing hidden role="status" aria-live="polite" class="px-3 pt-2 font-body text-[11px] text-primary sm:px-4">
          <span class="material-symbols-outlined mr-1 inline-block align-middle text-[16px]">more_horiz</span>
          <span data-chat-typing-text></span>
        </p>
        <div class="flex flex-wrap gap-1.5 px-3 pt-3 sm:px-4" aria-label="{{ __t('দ্রুত বার্তার নমুনা') }}">
          <button type="button" data-chat-quick="{{ __t('কখন আপনার সুবিধা হবে?') }}" class="min-h-8 rounded-full border border-outline-variant px-2.5 py-1 font-body text-[11px] leading-tight text-on-surface-variant hover:bg-surface-container">{{ __t('কখন আপনার সুবিধা হবে?') }}</button>
          <button type="button" data-chat-quick="{{ __t('কোন সেফ হাব কাছে হয়?') }}" class="min-h-8 rounded-full border border-outline-variant px-2.5 py-1 font-body text-[11px] leading-tight text-on-surface-variant hover:bg-surface-container">{{ __t('কোন সেফ হাব কাছে হয়?') }}</button>
          <button type="button" data-chat-quick="{{ __t('আমি পৌঁছে গেছি।') }}" class="min-h-8 rounded-full border border-outline-variant px-2.5 py-1 font-body text-[11px] leading-tight text-on-surface-variant hover:bg-surface-container">{{ __t('আমি পৌঁছে গেছি।') }}</button>
          <button type="button" data-chat-quick="{{ __t('এই সময়টি কি আপনার জন্য ঠিক আছে?') }}" class="min-h-8 rounded-full border border-outline-variant px-2.5 py-1 font-body text-[11px] leading-tight text-on-surface-variant hover:bg-surface-container">{{ __t('এই সময়টি কি আপনার জন্য ঠিক আছে?') }}</button>
        </div>
        <form method="POST" action="{{ route('handovers.message', $handover) }}" class="space-y-2 px-3 pb-3 pt-2 sm:px-4 sm:pb-4"
              enctype="multipart/form-data" data-chat-form>
          @csrf
          <div id="chat-attach-preview" class="hidden items-center gap-2 rounded-xl border border-outline-variant bg-surface-container px-3 py-2">
            <img id="chat-attach-thumb" src="" alt="" class="h-12 w-12 rounded-lg object-cover border border-outline-variant">
            <span id="chat-attach-name" class="flex-1 min-w-0 truncate font-body text-body-sm text-on-surface-variant"></span>
            <button type="button" data-chat-attach-clear class="text-on-surface-variant hover:text-error" aria-label="{{ __t('সংযুক্তি বাদ দিন') }}">
              <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
          </div>
          <div class="flex min-w-0 items-center gap-2">
            <input type="file" name="attachment" accept="image/*" class="hidden" id="chat-attach-input" data-chat-attach>
            <button type="button" data-chat-attach-open aria-label="{{ __t('ছবি সংযুক্ত করুন') }}"
                    class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-outline-variant text-on-surface-variant hover:bg-surface-container">
              <span class="material-symbols-outlined text-[20px]">add_photo_alternate</span>
            </button>
            <input name="body" maxlength="1000" placeholder="{{ __t('বার্তা লিখুন… ফোন নম্বর শেয়ার করবেন না') }}"
                   data-chat-input autocomplete="off"
                   class="min-w-0 flex-1 rounded-xl border border-outline-variant bg-surface px-3 py-2 font-body text-sm">
            <button class="inline-flex min-h-10 shrink-0 items-center justify-center gap-1.5 whitespace-nowrap bg-primary text-on-primary rounded-xl px-3 py-2 font-label text-xs">
              <span class="material-symbols-outlined">send</span> {{ __t('পাঠান') }}
            </button>
          </div>
        </form>
        <p class="font-body text-[12px] text-on-surface-variant inline-flex items-center gap-1" data-chat-status>
          <span class="material-symbols-outlined text-[14px]">bolt</span> {{ __t('লাইভ — নতুন বার্তা নিজে নিজেই দেখা যাবে') }}
        </p>
        <p class="font-body text-body-sm text-on-surface-variant inline-flex items-center gap-1">
          <span class="material-symbols-outlined text-[16px]">lock</span> {{ __t('নিরাপত্তার জন্য ফোন নম্বর বা ঠিকানা চ্যাটে শেয়ার করা নিষিদ্ধ।') }}
        </p>
      </section>
