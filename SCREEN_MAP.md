# স্ক্রিন ↔ রুট ↔ Blade ম্যাপিং

৫৪টি ডিজাইন স্ক্রিন (`screens_v2/`) থেকে বাস্তবায়ন। সব রুট `routes/web.php`-এ।

| # | স্ক্রিন | রুট | Blade ফাইল | নোট |
|---|---|---|---|---|
| 01 | home | `GET /` | `public/home.blade.php` | হিরো, তহবিল কার্ড, কাছের উপহার, হাব, ৩ ধাপ, কাউন্টার, গল্প |
| 02 | explore | `GET /explore` | `public/explore.blade.php` | q / category / district / condition / sort + পেজিনেশন |
| 03 | gift detail | `GET /gifts/{slug}` | `public/gift-detail.blade.php` | ব্রেডক্রাম্ব, দাতা কার্ড, সংরক্ষণ, নিরাপত্তা অঙ্গীকার |
| 04 | wishlist | `GET /wishes` | `public/wishes.blade.php` | urgency ফিল্টার, গোপন পরিচয় |
| 05 | campaigns | `GET /campaigns` | `public/campaigns.blade.php` | প্রগ্রেস বার, স্ট্যাট |
| 06 | campaign detail | `GET /campaigns/{slug}` | `public/campaign-detail.blade.php` | সমাপ্ত হলে read-only, স্বচ্ছ লেজার |
| 07 | donate | `GET /donate` | `member/donate.blade.php` | প্রিসেট/কাস্টম পরিমাণ, গেটওয়ে |
| 08 | impact | `GET /impact` | `public/impact.blade.php` | লাইভ মেট্রিক, ৬ মাসের চার্ট, সর্বজনীন লেজার |
| 09 | stories | `GET /stories` | `public/stories.blade.php` | কৃতজ্ঞতা দেয়াল |
| 10 | safe hubs | `GET /safe-hubs` | `public/safe-hubs.blade.php` | + `hub-show.blade.php` বিস্তারিত |
| 11 | safety centre | `GET /safety` | `public/safety.blade.php` | |
| 12 | legal pages | `GET /legal/{page}` | `public/legal.blade.php` | privacy, terms, charter, partners |
| 13 | volunteer apply | `GET|POST /volunteer/apply` | `public/volunteer-apply.blade.php` | দিনভিত্তিক availability |
| 14 | login / register | `/login`, `/register` | `auth/login`, `auth/register` | ট্যাব সুইচার, শক্তি মিটার, লকআউট বার্তা |
| 15 | forgot password | `/forgot-password` | `auth/forgot-password.blade.php` | মোবাইল বা ইমেইল |
| 16 | reset password | `/reset-password/{token}` | `auth/reset-password.blade.php` | |
| 17 | onboarding | `/welcome` | `auth/onboarding.blade.php` | বিভাগ/জেলা, intent, সনদ |
| 18 | member dashboard | `/dashboard` | `member/dashboard.blade.php` | স্ট্যাট, চলমান হস্তান্তর, তালিকা, চাওয়া |
| 19 | post a gift | `GET|POST /gifts/create` | `member/listing-create.blade.php` | ছবি আপলোড (৪টি পর্যন্ত) |
| 20 | edit listing | `GET /gifts/{id}/edit` | `member/listing-edit.blade.php` | প্রত্যাহার সহ |
| 21 | post a wish | `GET|POST /wishes/create` | `member/wish-create.blade.php` | |
| 22 | wish confirmation | `GET /wishes/{id}` | `public/wish-show.blade.php` | সহায়তার প্রস্তাব |
| 23 | donor match acceptance | `GET|POST /matches/{listing}` | `member/wish-match.blade.php` | গ্রহণে হস্তান্তর তৈরি হয় |
| 24 | manage handovers | `GET /handovers` | `member/handovers.blade.php` | role ফিল্টার (দাতা/গ্রহীতা) |
| 25 | coordination chat | `GET /handovers/{id}` | `member/handover-show.blade.php` | বার্তা, সময়/হাব নির্ধারণ |
| 26 | handover PIN | `GET|POST /handovers/{id}/pin` | `member/handover-pin.blade.php` | গ্রহীতা ৪০৩ পান |
| 27 | saved gifts | `GET /saved` | `member/saved.blade.php` | |
| 28 | notifications | `GET /notifications` | `member/notifications.blade.php` | সব পঠিত |
| 29 | profile settings | `GET|PUT /settings/profile` | `member/profile.blade.php` | + পাসওয়ার্ড পরিবর্তন |
| 30 | chat list | `GET /chat` | `member/chat-list.blade.php` | |
| 31 | safety incident report | `GET|POST /report` | `public/safety-report.blade.php` | লগইন ছাড়াও জমা দেওয়া যায় |
| 32 | mediator desk | `GET /mediator/desk` | `mediator/desk.blade.php` | `handovers.mediate` পারমিশন |
| 33 | super admin overview | `GET /admin` | `admin/dashboard.blade.php` | মেট্রিক, সাপ্তাহিক চার্ট, কিউ |
| 34 | analytics | `GET /admin/analytics` | `admin/analytics.blade.php` | ফানেল, ক্যাটাগরি, গেটওয়ে |
| 35 | moderation queue | `GET /admin/moderation` | `admin/moderation.blade.php` | অনুমোদন/প্রত্যাখ্যান |
| 36 | volunteer applications | `GET /admin/volunteer-applications` | `admin/volunteer-applications.blade.php` | ভূমিকা প্রদান |
| 37 | volunteers area | `GET /admin/volunteers` | `admin/volunteers.blade.php` | হাব অ্যাসাইনমেন্ট |
| 38 | members & roles | `GET /admin/users` | `admin/users.blade.php` | সার্চ, ভূমিকা, স্থগিত |
| 39 | audit log | `GET /admin/audit-logs` | `admin/audit-logs.blade.php` | hash-chain ব্যাখ্যা |
| 40 | CMS | `GET /admin/cms` | `admin/cms.blade.php` | গল্প মডারেশন সহ |
| 41 | categories & footer | `GET|POST /admin/categories` | `admin/categories.blade.php` | নতুন ক্যাটাগরি ফর্ম |
| 42 | pages & ads | `GET /admin/pages-ads` | `admin/pages-ads.blade.php` | |
| 43 | location hierarchy | `GET /admin/locations` | `admin/locations.blade.php` | ফিল্ড বাধ্যতামূলক সেটিংস |
| 44 | donations | `GET /admin/donations` | `admin/donations.blade.php` | যাচাই অ্যাকশন |
| 45 | partners | `GET /admin/partners` | `admin/partners.blade.php` | |
| 46 | branding | `GET /admin/branding` | `admin/branding.blade.php` | ৫১ টোকেনের লাইভ প্যালেট |
| 47 | login settings | `GET /admin/settings/login` | `admin/settings-login.blade.php` | |
| 48 | mail settings | `GET /admin/settings/mail` | `admin/settings-mail.blade.php` | XAMPP নোট |
| 49 | storage settings | `GET /admin/settings/storage` | `admin/settings-storage.blade.php` | storage:link নোট |
| 50 | system health | `GET /admin/settings/system` | `admin/settings-system.blade.php` | চেকলিস্ট + ভার্সন |
| 51 | API tokens | `GET /admin/api-access` | `admin/api-access.blade.php` | UI প্রস্তুত, Sanctum বাকি |
| 52 | error 403 | — | `errors/403.blade.php` | |
| 53 | error 404 | — | `errors/404.blade.php` | |
| 54 | error 500 | — | `errors/500.blade.php` | |

## শেয়ার্ড কম্পোনেন্ট

- `partials/public-header.blade.php`, `partials/mobile-drawer.blade.php`, `partials/public-footer.blade.php`
- `partials/member-header.blade.php`, `partials/member-bottom-nav.blade.php`
- `partials/admin-header.blade.php`, `partials/admin-sidebar.blade.php`, `partials/flash.blade.php`
- `components/gift-card`, `components/gift-media`, `components/status-chip`, `components/empty-state`, `components/section-heading`, `components/form/field`
- `vendor/pagination/hiba.blade.php` — বাংলা পেজিনেশন

## ডিজাইন স্ক্রিনের ডেমো-অংশ যা ইচ্ছাকৃতভাবে বাদ

ডিজাইনের ভেতরে থাকা QA-জনিত অংশ বাস্তবায়নে রাখা হয়নি (এগুলো প্রোডাকশন UI নয়):
- প্রতিটি স্ক্রিনের উপরে "স্ক্রিন স্টেট (ডেমো)" সুইচার
- ৪টি error/loading ভ্যারিয়েন্ট একই পাতায় দেখানো
- হোমের "ফান্ড কার্ড বন্ধ (OFF)" ডেমো টগল — বাস্তবে তহবিল কার্ড প্রশাসন নিয়ন্ত্রিত (চালু/বন্ধ ডেটা থেকে আসে)
- `aria-disabled` ডেমো লিংক → প্রকৃত রুট
