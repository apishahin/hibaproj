{{--
  v25 — ক্যাটাগরি সেকশনের “খোলা/বন্ধ” অবস্থা।
  · ডিফল্ট মান আসে অ্যাডমিন সেটিংস থেকে (home.categories_expanded)
  · ব্যবহারকারী একবার বন্ধ করলে সেটি সেশনে ও localStorage-এ মনে থাকে
  · টগল করলে পাতা রিলোড হয় না — শুধু ছোট একটা POST
--}}
@php
  $catOpenDefault = \App\Support\HomeCategories::initialOpen();
  $catOpenDefaultJs = $catOpenDefault ? 'true' : 'false';
@endphp
@once
  <script>
    window.hibaCategories = function () {
      return {
        open: false,
        init() {
          let stored = null;
          try {
            const raw = localStorage.getItem('hiba.categories.open');
            if (raw !== null) stored = raw === '1';
          } catch (e) { /* private mode */ }
          this.open = stored === null ? {{ $catOpenDefaultJs }} : stored;
        },
        save() {
          try { localStorage.setItem('hiba.categories.open', this.open ? '1' : '0'); } catch (e) {}
          try {
            fetch('{{ route('home.categories.pref') }}', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', Accept: 'application/json' },
              body: JSON.stringify({ open: this.open }),
              keepalive: true,
            });
          } catch (e) { /* নেটওয়ার্ক সমস্যা — কেবল লোকাল সেটিং */ }
        },
      };
    };
  </script>
@endonce
