Hiba Login, Mobile Navigation, Onboarding Location and PWA Update

Laravel project root-এ overlay করার source ও matching test files। ZIP-এ কোনো live deploy বা database operation নেই।

এই আপডেটে:
- OTP-only /login direct phone form দেখায়; matching regression test আছে।
- OTP পাঠানো/verify একই card/modal-এ; login success admin-selected destination-এ যায়।
- Mobile public/member header দেখা যায় কিন্তু sticky নয়; desktop sticky থাকে। Admin header mobile-এ non-sticky।
- Member mobile bottom nav-এ Home, Stories, Gift, Messages, Handover, Account; account icon-এর underline বন্ধ। Guest nav-এর existing Search/Stories/Login flow রাখা হয়েছে।
- OTP login sheet-এর “আগে দেখে নিন” এবং “পরে” footer সরানো হয়েছে।
- /welcome form-এ বিভাগ → জেলা → উপজেলা → ইউনিয়ন/এলাকা cascade ও location detect control; stored location ও tree একসাথে লোড হয়, parent-child validation আছে, upazila/union user profile-এ সংরক্ষিত হয়।
- PWA install card থেকে Later button ও তার admin text option সরানো হয়েছে; close icon দিয়ে prompt dismiss করা যায়।
- সংশ্লিষ্ট Feature tests অন্তর্ভুক্ত। সম্পূর্ণ suite: 359 passed (6069 assertions)।

Windows লোকাল overlay-এর আগে backup নিন। ZIP-এ .env, database বা migrations নেই। পুরোনো fingerprinted public/build asset delete করার দরকার নেই।

অন্তর্ভুক্ত নতুন/আপডেট source:
- app/Http/Controllers/Admin/SettingsController.php
- app/Http/Controllers/Auth/LoginController.php
- app/Http/Controllers/Auth/OtpLoginController.php
- app/Http/Controllers/OnboardingController.php
- app/Support/Settings.php
- resources/views/auth/login.blade.php
- resources/views/auth/onboarding.blade.php
- resources/views/components/location-cascade.blade.php
- resources/views/partials/guest-auth.blade.php
- resources/views/partials/public-header.blade.php
- resources/views/partials/member-header.blade.php
- resources/views/partials/admin-header.blade.php
- resources/views/partials/public-bottom-nav.blade.php
- resources/views/partials/member-bottom-nav.blade.php
- resources/views/partials/mobile-user-menu.blade.php
- resources/views/partials/user-menu.blade.php
- resources/views/partials/pwa-install.blade.php
- resources/js/guest-auth.js
- resources/js/app.js
- tests/Feature/AuthTest.php
- tests/Feature/V16FeaturesTest.php
- tests/Feature/GuestAuthSheetV258Test.php
- tests/Feature/V17EasyLoginTest.php
- public/build/manifest.json এবং আগের bundle assets
