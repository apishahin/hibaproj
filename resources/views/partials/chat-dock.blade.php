{{--
  v25 — চ্যাট আইকনে চাপলে আর সরাসরি পাতা বদলায় না; নিচ থেকে একটা ছোট “চ্যাট ডক” খোলে।
  · বাঁয়ে থ্রেডের তালিকা (কোন হস্তান্তরের আলাপ), ডানে বার্তা — সব একই প্যানেলে
  · হস্তান্তর পাতা থেকে আলাদা কোথাও যেতে হয় না; “পুরো পাতা” চাইলে লিংক আছে
  · নতুন বার্তা ৭ সেকেন্ডে নিজে নিজে আসে (আগের মতোই)
--}}
@auth
  @php
    $dockThreads = \App\Models\Handover::with(['listing:id,title,slug', 'donor:id,name', 'recipient:id,name'])
      ->with(['messages' => fn ($q) => $q->latest()->limit(1)])
      ->where(fn ($w) => $w->where('donor_id', auth()->id())->orWhere('recipient_id', auth()->id()))
      ->orderByDesc('updated_at')
      ->limit(8)->get();
    $dockUnread = \App\Http\Controllers\MessageController::counts(auth()->user())['messages'] ?? 0;
  @endphp

  <div x-data="chatDock" x-cloak
       @hiba-open-chat.window="open = true; refreshListCount()">
    {{-- ভাসমান বাটন (মোবাইল ও ডেস্কটপ) --}}
    <button type="button" @click="toggle()" x-show="!open"
            class="fixed z-[70] bottom-20 lg:bottom-6 right-4 lg:right-6 w-14 h-14 rounded-full bg-primary text-on-primary shadow-xl inline-flex items-center justify-center hover:bg-primary-hover"
            :aria-expanded="open ? 'true' : 'false'" aria-controls="hiba-chat-dock"
            aria-label="{{ __t('চ্যাট খুলুন') }}">
      <span class="material-symbols-outlined text-[26px]">forum</span>
      <span x-show="unread > 0" x-text="unread > 99 ? '99+' : unread"
            class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1 rounded-full bg-error text-on-error font-label text-[11px] leading-5 text-center"></span>
    </button>

    {{-- ডক প্যানেল --}}
    {{-- v25.2 — মোবাইলে ডক এখন নিচের নেভের ঠিক উপরে বসে (আগে नেভ ঢেকে দিত);
         বড় পর্দায় আগের মতোই ডান-নিচের কোণে --}}
    <div id="hiba-chat-dock" x-show="open" x-transition.opacity
         class="fixed z-[75] inset-x-2 sm:inset-x-auto sm:right-6 sm:bottom-6 sm:w-[26rem]
                max-h-[calc(100dvh-11rem)] lg:max-h-[80vh] flex flex-col rounded-2xl border border-outline-variant
                bg-surface-container-lowest shadow-2xl overflow-hidden">
      <div class="flex items-center gap-2 px-3 py-2 bg-primary text-on-primary">
        <span class="material-symbols-outlined text-[20px]">forum</span>
        <button type="button" @click="backToList()" x-show="active" class="material-symbols-outlined text-[20px]" aria-label="{{ __t('তালিকায় ফিরুন') }}">arrow_back</button>
        <p class="font-label text-label-lg flex-1 min-w-0 truncate" x-text="active ? activeTitle : '{{ __t('বার্তা') }}'"></p>
        <a href="{{ route('messages.index') }}" class="font-body text-[12px] underline opacity-90">{{ __t('পুরো পাতা') }}</a>
        <button type="button" @click="open = false" aria-label="{{ __t('বন্ধ করুন') }}" class="material-symbols-outlined text-[20px]">close</button>
      </div>

      {{-- ১) থ্রেডের তালিকা --}}
      <div x-show="!active" class="flex-1 overflow-y-auto divide-y divide-outline-variant/60">
        @forelse ($dockThreads as $th)
          @php($last = $th->messages->first())
          <button type="button" @click="openThread({{ $th->id }}, '{{ addslashes(content_t($th->listing->title ?? '', __t('হস্তান্তর'))) }}', '{{ route('handovers.messages.feed', $th) }}', '{{ route('handovers.message', $th) }}', '{{ route('handovers.messages.read', $th) }}')"
                  class="w-full text-left px-3 py-2.5 hover:bg-surface-container flex items-center gap-2">
            <span class="w-9 h-9 rounded-full bg-primary-fixed text-on-primary-fixed inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-[18px]">handshake</span>
            </span>
            <span class="min-w-0 flex-1">
              <span class="block font-label text-label-md text-on-surface truncate">{{ content_t($th->listing->title ?? '', __t('হস্তান্তর')) }}</span>
              <span class="block font-body text-[12px] text-on-surface-variant truncate">
                {{ content_t(\Illuminate\Support\Str::limit((string) $last?->body, 40) ?: __t('কোনো বার্তা নেই')) }}
              </span>
            </span>
            <span class="material-symbols-outlined text-[18px] text-on-surface-variant">chevron_right</span>
          </button>
        @empty
          <div class="p-6 text-center space-y-1">
            <span class="material-symbols-outlined text-[32px] text-on-surface-variant">forum</span>
            <p class="font-body text-body-sm text-on-surface-variant">{{ __t('এখনো কোনো চ্যাট নেই — উপহারের অনুরোধ গৃহীত হলে এখানে আলাপ শুরু হবে।') }}</p>
            <a href="{{ route('listings.explore') }}" class="inline-flex items-center gap-1 font-label text-label-md text-primary pt-1">
              <span class="material-symbols-outlined text-[16px]">search</span> {{ __t('কাছের উপহার দেখুন') }}
            </a>
          </div>
        @endforelse
      </div>

      {{-- ২) একটি থ্রেডের বার্তা --}}
      <div x-show="active" class="flex-1 flex flex-col min-h-0">
        <div class="flex-1 overflow-y-auto p-3 space-y-2" x-ref="feed" style="max-height: 46vh">
          <template x-for="m in messages" :key="m.id">
            <div class="flex gap-2" :class="m.mine ? 'flex-row-reverse' : ''">
              <div class="max-w-[80%] rounded-xl px-2.5 py-1.5 space-y-0.5"
                   :class="m.mine ? 'bg-primary text-on-primary' : 'bg-surface-container text-on-surface'">
                <p class="font-label text-[11px] opacity-80" x-text="m.sender + ' • ' + m.time"></p>
                <template x-if="m.attachment">
                  <a :href="m.attachment.url" target="_blank" rel="noopener" class="block">
                    <img :src="m.attachment.thumb || m.attachment.url" alt="" class="rounded-lg max-h-40">
                  </a>
                </template>
                <p class="font-body text-body-sm whitespace-pre-line" x-text="m.body"></p>
              </div>
            </div>
          </template>
          <p x-show="!messages.length" class="font-body text-[12px] text-on-surface-variant text-center pt-6">
            {{ __t('প্রথম বার্তাটি আপনিই লিখুন — নিরাপত্তার জন্য ফোন নম্বর বা ঠিকানা দেবেন না।') }}
          </p>
        </div>

        <form @submit.prevent="send($event)" class="p-2 border-t border-outline-variant space-y-1.5"
              enctype="multipart/form-data">
          <div class="flex gap-1.5">
            <input type="file" accept="image/*" class="hidden" x-ref="file">
            <button type="button" @click="$refs.file.click()" aria-label="{{ __t('ছবি সংযুক্ত করুন') }}"
                    class="w-10 shrink-0 rounded-lg border border-outline-variant text-on-surface-variant inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]">add_photo_alternate</span>
            </button>
            <input x-model="draft" maxlength="1000" :disabled="sending"
                   placeholder="{{ __t('বার্তা লিখুন…') }}" autocomplete="off"
                   class="flex-1 rounded-lg border border-outline-variant bg-surface px-3 py-2 font-body text-body-sm">
            <button :disabled="sending || (!draft.trim() && !$refs.file.files.length)"
                    class="w-10 shrink-0 rounded-lg bg-primary text-on-primary inline-flex items-center justify-center disabled:opacity-50">
              <span class="material-symbols-outlined text-[18px]">send</span>
            </button>
          </div>
          <p class="font-body text-[11px] text-on-surface-variant">{{ __t('লাইভ — নতুন বার্তা নিজে নিজেই দেখা যাবে।') }}</p>
        </form>
      </div>
    </div>
  </div>

  @once
  <script>
    document.addEventListener('alpine:init', () => {
      if (!window.Alpine) return;
      window.Alpine.data('chatDock', () => hibaChatDock(window.__hibaChatDockConfig || { unread: 0 }));
    });
  </script>
  <script>
    window.__hibaChatDockConfig = { unread: {{ (int) $dockUnread }} };
    function hibaChatDock(config) {
      return {
        open: false,
        unread: Number(config.unread || 0),
        active: null,
        activeTitle: '',
        messages: [],
        draft: '',
        sending: false,
        lastId: 0,
        timer: null,
        endpoints: { feed: '', send: '', read: '' },

        toggle() {
          this.open = !this.open;
          if (this.open) this.refreshListCount();
        },
        backToList() { this.active = null; this.stopPolling(); },
        openThread(id, title, feed, send, read) {
          this.active = { id };
          this.activeTitle = title;
          this.endpoints = { feed, send, read };
          this.messages = [];
          this.lastId = 0;
          this.load();
          this.startPolling();
          fetch(read, { method: 'POST', headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' } }).catch(() => {});
        },
        async load() {
          try {
            const r = await fetch(this.endpoints.feed + '?after=' + this.lastId, { headers: { Accept: 'application/json' } });
            if (!r.ok) return;
            const d = await r.json();
            (d.messages || []).forEach((m) => this.messages.push(m));
            if (d.last_id) this.lastId = d.last_id;
            this.$nextTick(() => {
              const f = this.$refs.feed;
              if (f) f.scrollTop = f.scrollHeight;
            });
          } catch (e) { /* নেটওয়ার্ক সমস্যা — পরের পোলে আবার চেষ্টা */ }
        },
        startPolling() {
          this.stopPolling();
          this.timer = setInterval(() => { if (!document.hidden && this.open) this.load(); }, 7000);
        },
        stopPolling() { if (this.timer) { clearInterval(this.timer); this.timer = null; } },
        async send(e) {
          if (!this.active) return;
          const file = this.$refs.file?.files?.[0];
          if (!this.draft.trim() && !file) return;
          this.sending = true;
          const fd = new FormData();
          fd.append('body', this.draft);
          if (file) fd.append('attachment', file);
          try {
            const r = await fetch(this.endpoints.send, {
              method: 'POST',
              headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' },
              body: fd,
            });
            const d = await r.json().catch(() => ({}));
            if (d.ok && d.message) {
              this.messages.push(d.message);
              this.lastId = Math.max(this.lastId, d.message.id || 0);
              this.draft = '';
              if (this.$refs.file) this.$refs.file.value = '';
            } else {
              window.hibaToast?.(d.message || '{{ __t('বার্তা পাঠানো যায়নি।') }}', true);
            }
          } catch (err) {
            window.hibaToast?.('{{ __t('সংযোগ পাওয়া যায়নি — আবার চেষ্টা করুন।') }}', true);
          }
          this.sending = false;
        },
        refreshListCount() {
          fetch('{{ route('messages.unread') }}', { headers: { Accept: 'application/json' } })
            .then((r) => (r.ok ? r.json() : {}))
            .then((d) => { this.unread = Number(d.messages ?? d.counts?.messages ?? this.unread) || 0; })
            .catch(() => {});
        },
      };
    }
  </script>
  @endonce
@endauth
