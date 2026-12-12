{{-- v21 — মেইলের প্লেইন-টেক্সট সংস্করণ (Laravel-এর ডিফল্ট ফুটার বাদ) --}}
{{ $slot }}

—
{{ setting('site.name', 'হীবা') }} · প্রতিবেশী সহযোগিতা
{{ url('/') }}
@if (setting('site.support_phone'))
সহায়তা: {{ setting('site.support_phone') }}
@endif
এই মেইলটি স্বয়ংক্রিয়ভাবে পাঠানো হয়েছে — উত্তর দিলে কেউ দেখবে না।
