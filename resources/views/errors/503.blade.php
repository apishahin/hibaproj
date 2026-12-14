@php
  // v25.9 — আপডেটের সময় সাময়িক “রক্ষণাবেক্ষণ” পাতা (দুই ভাষায়)
  $lang = isset($__forceEn) || request()->query('locale') === 'en' ? 'en' : 'bn';
  $t = $lang === 'en'
    ? ['title' => 'Back in a moment', 'body' => 'Hiba is being updated. Please refresh in a minute — your data is safe.', 'foot' => 'Thank you for your patience.']
    : ['title' => 'একটু পরেই ফিরছি', 'body' => 'হীবা আপডেট হচ্ছে। এক মিনিট পর পাতাটা রিফ্রেশ করুন — আপনার কোনো তথ্য মুছে যাবে না।', 'foot' => 'ধৈর্যের জন্য ধন্যবাদ।'];
@endphp
<!doctype html>
<html lang="{{ $lang }}" dir="ltr" class="light">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>{{ $t['title'] }} — {{ $lang === 'en' ? 'Hiba' : 'হীবা' }}</title>
  <meta http-equiv="refresh" content="60">
  <style>
    :root { --bg: #f6f8f6; --card: #ffffff; --ink: #14261d; --muted: #5b6b60; --brand: #0a5c4a; --line: #dde5df; }
    @media (prefers-color-scheme: dark) {
      :root { --bg: #0e1713; --card: #16221c; --ink: #e8f1ec; --muted: #a9bbb2; --brand: #4fd2a8; --line: #24352c; }
    }
    * { box-sizing: border-box; }
    body {
      margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
      background: var(--bg); color: var(--ink);
      font-family: 'Hind Siliguri', 'Noto Sans Bengali', system-ui, -apple-system, 'Segoe UI', sans-serif;
    }
    .card {
      width: min(480px, 100%); background: var(--card); border: 1px solid var(--line);
      border-radius: 20px; padding: 28px 24px; text-align: center;
      box-shadow: 0 8px 28px rgba(10, 40, 28, .08);
    }
    .mark {
      width: 56px; height: 56px; margin: 0 auto 16px; border-radius: 16px;
      display: grid; place-items: center; background: color-mix(in srgb, var(--brand) 14%, transparent);
      color: var(--brand); font-size: 28px;
    }
    h1 { font-size: 21px; margin: 0 0 8px; letter-spacing: -.2px; }
    p { margin: 0; color: var(--muted); font-size: 15px; line-height: 1.7; }
    .bar { height: 4px; margin: 22px auto 0; width: 100%; border-radius: 99px; background: var(--line); overflow: hidden; }
    .bar span { display: block; height: 100%; width: 40%; border-radius: 99px; background: var(--brand); animation: slide 1.6s ease-in-out infinite; }
    @keyframes slide { 0% { transform: translateX(-100%); } 100% { transform: translateX(250%); } }
    small { display: block; margin-top: 18px; color: var(--muted); font-size: 12.5px; }
    a { color: var(--brand); }
    @media (prefers-reduced-motion: reduce) { .bar span { animation: none; width: 100%; } }
  </style>
</head>
<body>
  <main class="card">
    <div class="mark" aria-hidden="true">🕊️</div>
    <h1>{{ $t['title'] }}</h1>
    <p>{{ $t['body'] }}</p>
    <div class="bar" role="progressbar" aria-label="{{ $t['title'] }}"><span></span></div>
    <small>{{ $t['foot'] }}</small>
  </main>
</body>
</html>
