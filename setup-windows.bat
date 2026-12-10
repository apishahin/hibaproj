@echo off
chcp 65001 >nul
echo ================================================
echo   হীবা (Hiba) — Windows / XAMPP সেটআপ
echo ================================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ত্রুটি] php পাওয়া যায়নি। XAMPP-এর php ফোল্ডার PATH-এ যোগ করুন
  echo         অথবা C:\xampp\php\php.exe ব্যবহার করুন।
  pause & exit /b 1
)
where composer >nul 2>nul
if errorlevel 1 (
  echo [ত্রুটি] composer পাওয়া যায়নি। https://getcomposer.org/Composer-Setup.exe ইনস্টল করুন।
  pause & exit /b 1
)

if not exist .env (
  copy .env.example .env >nul
  echo [১/৫] .env তৈরি হয়েছে
)

echo [২/৫] composer install চলছে...
call composer install --no-interaction
if errorlevel 1 ( echo composer install ব্যর্থ & pause & exit /b 1 )

echo [৩/৫] অ্যাপ কী তৈরি...
call php artisan key:generate

echo [৪/৫] ডাটাবেস মাইগ্রেশন ও ডেমো ডেটা...
call php artisan migrate:fresh --seed --force
call php artisan storage:link
call php artisan optimize:clear

echo [৫/৫] ফ্রন্টএন্ড বিল্ড (public/build আগেই তৈরি আছে — না হলে npm লাগবে)...
if exist package.json (
  where npm >nul 2>nul
  if not errorlevel 1 (
    call npm install --no-audit --no-fund
    call npm run build
  ) else (
    echo    [নোট] npm নেই — আগে থেকে বিল্ড করা public/build ব্যবহার হবে।
  )
)

echo.
echo ================================================
echo  সম্পন্ন! এখন চালান:  php artisan serve
echo  অথবা XAMPP-এ খুলুন: http://localhost/hibaproj/public
echo  ডেমো লগইন: admin@hiba.test / password
echo ================================================
pause
