  {{-- v25.3 — ইনলাইন স্ক্রিপ্টে __t(...) কাজ করার জন্য (সদস্য/অ্যাডমিন লেআউটেও) --}}
  <script>
    window.__t = window.__t || function (s) {
      if (typeof s !== 'string') return s;
      var map = @json(app()->getLocale() === 'en' ? (\Illuminate\Support\Facades\Lang::get('ui') ?? []) : []);
      return Object.prototype.hasOwnProperty.call(map, s) ? map[s] : s;
    };
  </script>
