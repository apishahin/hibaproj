# হীবা (Hiba) — প্রতিবেশী সহযোগিতা প্ল্যাটফর্ম

মর্যাদাপূর্ণ প্রতিবেশী সহযোগিতা: যা প্রয়োজন তা কাছেই আছে। ফ্রি উপহার, উইশলিস্ট, সেফ হাব, মধ্যস্থতাকারী-যাচাইকৃত হস্তান্তর।

**স্ট্যাক:** Laravel 12 · Blade SSR · Tailwind v4 (`@theme` টোকেন) · Alpine.js · Spatie Permission · PHPUnit · SQLite/MySQL

---

## ⚡ দ্রুত শুরু (৩ ধাপ)

### ১. PHP + Composer আছে কি না দেখুন
```bash
php -v          # 8.2 বা তার বেশি হতে হবে
composer -V
```

### ২. ডিপেন্ডেন্সি ও ডেটাবেস
```bash
cd app
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate:fresh --seed --force
php artisan storage:link --force
```
> Windows PowerShell-এ `cp`/`touch` কাজ করে। `cmd`-এ: `copy .env.example .env` এবং `type nul > database\database.sqlite`।

### ৩. চালু করুন
```bash
php artisan serve
```
👉 http://127.0.0.1:8000

**উইন্ডোজে এক ক্লিকে:** `app` ফোল্ডারের ভেতরে **`setup-windows.bat`** ডাবল-ক্লিক করুন।

---

## 🔑 ডেমো লগইন (পাসওয়ার্ড সবগুলোর `password`)

| ইমেইল | ভূমিকা | যা দেখবেন |
|---|---|---|
| `admin@hiba.test` | সুপার অ্যাডমিন | প্রশাসন ড্যাশবোর্ড, মডারেশন, ইউজার, অডিট লগ |
| `moderator@hiba.test` | মডারেটর | মডারেশন কিউ, ভলান্টিয়ার আবেদন |
| `mediator@hiba.test` | মধ্যস্থতাকারী | মধ্যস্থতাকারী ডেস্ক, PIN যাচাই |
| `member@hiba.test` | সদস্য | নিজের ২টি উপহার, চলমান হস্তান্তর, চ্যাট, নোটিফিকেশন |

> **গ্রহীতার PIN** কোথায়? সদস্য হিসেবে হস্তান্তর পাতায় গিয়ে **"PIN যাচাই পাতায় যান"** — নিজের ৬-সংখ্যার কোড দেখতে পাবেন (৩+৩ ফরম্যাটে)। দাতা/মধ্যস্থতাকারী সেটি দিয়ে যাচাই করবেন।

---

## 🧱 প্রজেক্ট কাঠামো

```
hibaproj/
├── public/            ওয়েব রুট (index.php, fonts/, build/)
├── app/               কন্ট্রোলার, মডেল (২৩), নোটিফিকেশন
├── resources/views/   ৭৯ Blade (public / member / admin / components)
├── resources/css/     app.css — ৫১ ডিজাইন টোকেন + লোকাল ফন্ট
├── database/          ৯ মাইগ্রেশন (২৮ টেবিল), ৭ সিডার, ৯ ফ্যাক্টরি
├── routes/web.php     ৮৮ রুট (পাবলিক + সদস্য + অ্যাডমিন)
├── tests/Feature/     ১০ ফাইল — ৫৬ টেস্ট
├── docs/              SCREEN_MAP.md, design_tokens.json, ডিজাইন নোট
└── setup-windows.bat  উইন্ডোজ/ XAMPP এক-ক্লিক সেটআপ
```

**৫৪ স্ক্রিন → রুট → Blade** ম্যাপিং: [`SCREEN_MAP.md`](SCREEN_MAP.md)

---

## ✅ যাচাই

```bash
php artisan test
# Tests: 56 passed (126 assertions)
```

`migrate:fresh --seed` দিয়ে ডেমো ডেটা আবার তৈরি: উপহার, চাওয়া, হস্তান্তর, ক্যাম্পেইন, গল্প, নোটিফিকেশন — সব বাংলায়।

---

## 🐬 MySQL ব্যবহার (ঐচ্ছিক)

`.env`-এ:
```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hiba
DB_USERNAME=root
DB_PASSWORD=
```
তারপর `php artisan migrate:fresh --seed --force`। সব মাইগ্রেশন SQLite ও MySQL দুটোতেই চলে।

---

## 🖥️ XAMPP দিয়ে চালানো

1. XAMPP Control Panel → **Apache** চালু
2. `C:\xampp\htdocs\hibaproj` ফোল্ডারে এই রিপো
3. খুলুন **http://localhost/hibaproj/public**

> Apache-এর ডকুমেন্ট রুট বদলাতে চাইলে: `httpd.conf` → `DocumentRoot "C:/xampp/htdocs/hibaproj/public"`

---

## 🔒 নিরাপত্তা (পুরোনো কোড কিটের তুলনায় যা ঠিক করা হয়েছে)

| সমস্যা | সমাধান |
|---|---|
| PIN লিক | শুধু `pin_hash` (+গ্রহীতার দেখার জন্য `pin_plain`, এনক্রিপ্টেড); serialize হয় না; গ্রহীতা যাচাই করতে পারেন না (403); ৫ বার ভুলে বন্ধ |
| মধ্যস্থতাকারী বেশি দেখতেন | শুধু নিজের হাব/নিজের হস্তান্তর |
| ভলান্টিয়ার অনুমোদনে ভূগোল বদলে যেত | অনুমোদনে শুধু role যোগ হয় (রিগ্রেশন টেস্ট আছে) |
| ভাঙা ফরেন কি | ২৮ টেবিল, সঠিক FK |
| বেনামি লেজারে নাম ফাঁস | `maskedTransaction()` |
| ব্রুটফোর্স | লগইন থ্রটল ৫/১৫ মিনিট, বাংলা এরর |

---

## 🚧 এখনো বাকি (ইচ্ছাকৃতভাবে স্কোপের বাইরে)

1. **bKash / SSLCommerz লাইভ পেমেন্ট** — অনুদান এখন `pending` থাকে, অ্যাডমিন যাচাই করেন (`webhook_events` টেবিল প্রস্তুত)
2. **SMS OTP** — এখন শুধু ইমেইল রিসেট
3. **CMS/সেটিংস ফর্মের ব্যাকএন্ড** — UI আছে, `platform_settings`-এ সেভ এখনো ওয়্যার করা হয়নি
4. **Sanctum API টোকেন** — `/admin/api-access` UI আছে, টোকেন ইস্যু হয় না
5. **ছবির রিসাইজ/থাম্বনেইল** — আপলোড হয়, অপ্টিমাইজ হয় না

---

## 📄 লাইসেন্স

প্রাইভেট প্রজেক্ট — হীবা উদ্যোগের জন্য তৈরি।
