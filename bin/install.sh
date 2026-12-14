#!/usr/bin/env bash
# =====================================================================
#  হীবা — প্রথমবারের সেটআপ (একবারই লাগবে)
#  চালান (সার্ভারে):   bash bin/install.sh
#
#  যা করে:  .env বানায় → key → ডেটাবেজ+ডেমো ডেটা → vendor → ক্যাশ
#           → পাবলিক ফাইল ওয়েব ফোল্ডারে বসায় → সাইট চালু করে
# =====================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"   # রিপো রুট = Laravel রুট
REPO_DIR="$APP_DIR"
cd "$APP_DIR"

# ---------- প্রস্তুতি ----------
echo "======================================"
echo " হীবা — প্রথম সেটআপ"
echo "======================================"
php -r 'exit(version_compare(PHP_VERSION, "8.2", ">=") ? 0 : 1);' || {
  echo "❌ PHP 8.2+ দরকার (এখন $(php -r 'echo PHP_VERSION;'))"; echo "   cPanel → MultiPHP Manager থেকে বদলান"; exit 1; }
echo "✓ PHP $(php -r 'echo PHP_VERSION;')"

for ext in pdo_sqlite mbstring openssl fileinfo tokenizer curl zip xml gd; do
  php -m | grep -qi "^$ext$" || echo "⚠️  PHP এক্সটেনশন নেই: $ext"
done

# ---------- ডকুমেন্ট-রুট ----------
# চারপাশে খুঁজি: ../public_html, ../<ডোমেইন>, বা HIBA_DOCROOT
if [ -n "${HIBA_DOCROOT:-}" ]; then
  DOCROOT="$HIBA_DOCROOT"
elif [ -d "$APP_DIR/../public_html" ]; then
  DOCROOT="$(cd "$APP_DIR/.." && pwd)/public_html"
elif [ -d "$APP_DIR/../../public_html" ]; then
  # cPanel: domains/<ডোমেইন>/hibaproj + domains/<ডোমেইন>/public_html
  DOCROOT="$(cd "$APP_DIR/../.." && pwd)/public_html"
else
  DOCROOT="$APP_DIR/public_html"
fi
echo "✓ ওয়েব ফোল্ডার: $DOCROOT"

# ---------- .env ----------
if [ -f .env ]; then
  echo "✓ .env আগেই আছে — স্বাগত, কিছু বদলাচ্ছি না"
else
  cp .env.example .env
  # APP_URL — অনুমান: ফোল্ডারের নাম থেকেই ডোমেইন
  GUESS="$(basename "$(dirname "$APP_DIR")")"
  [ "$GUESS" = "public_html" ] || [ "$GUESS" = "domains" ] && GUESS=""
  printf "\nসাইটের ঠিকানা (যেমন https://freesharebd.aabaz.com): "
  read -r SITE_URL || SITE_URL=""
  [ -n "$SITE_URL" ] && sed -i "s|^APP_URL=.*|APP_URL=$SITE_URL|" .env
  sed -i "s|^DB_DATABASE=.*||" .env
  printf "HIBA_DOCROOT=%s\n" "$DOCROOT" >> .env
  chmod 600 .env
  echo "✓ .env তৈরি"

  # HTTPS হলে সিকিউর কুকি, নাহলে লগইনই কাজ করত না
  case "$SITE_URL" in
    https://*) sed -i "s|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=true|" .env; echo "✓ HTTPS — সিকিউর কুকি চালু" ;;
    http://*)  sed -i "s|^SESSION_SECURE_COOKIE=.*|SESSION_SECURE_COOKIE=false|" .env; echo "⚠️  HTTP — সিকিউর কুকি বন্ধ (AutoSSL চালু করে পরে https করুন)" ;;
  esac
fi

SITE_URL="$(grep -E '^APP_URL=' .env | cut -d= -f2- | tr -d '"')"

# ---------- Composer ----------
if [ ! -f vendor/autoload.php ]; then
  echo "→ নির্ভরতা নামানো হচ্ছে (composer)…"
  composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
    || { echo "❌ composer ব্যর্থ — হোস্টিংকে জিজ্ঞেস করুন composer আছে কিনা"; exit 1; }
fi
echo "✓ vendor প্রস্তুত"

# APP_KEY — কেবল এখন (vendor এসেছে) সেট করা সম্ভব
if ! grep -qE '^APP_KEY=base64:.+' .env; then
  php artisan key:generate --force >/dev/null && echo "✓ APP_KEY বসানো হয়েছে"
else
  echo "✓ APP_KEY আগেই আছে"
fi

# ---------- ডেটাবেজ ----------
mkdir -p database storage/framework/{views,cache/data,sessions} storage/logs storage/app/public bootstrap/cache
if grep -q "^DB_CONNECTION=sqlite" .env; then
  [ -f database/database.sqlite ] || touch database/database.sqlite
fi
php artisan migrate --force

# ডেটা: HIBA_SEED=demo (ডিফল্ট) | HIBA_SEED=none
#   demo → ডেমো ইউজার/উপহার সহ    none → আসল সাইট + আপনার নিজের অ্যাডমিন
SEED_MODE="${HIBA_SEED:-demo}"
ADMIN_ARGS=""
[ -n "${HIBA_ADMIN_EMAIL:-}" ] && ADMIN_ARGS="--admin=${HIBA_ADMIN_EMAIL}"
[ -n "${HIBA_ADMIN_PASSWORD:-}" ] && ADMIN_ARGS="$ADMIN_ARGS --password=${HIBA_ADMIN_PASSWORD}"

if [ "$SEED_MODE" = "none" ]; then
  echo "→ আসল সাইট সেটআপ (ডেমো ডেটা ছাড়া)…"
  # shellcheck disable=SC2086
  php artisan hiba:setup $ADMIN_ARGS
else
  echo "→ সেটআপ + ডেমো ডেটা (২৭ ইউজার, ৪২ উপহার)…"
  # shellcheck disable=SC2086
  php artisan hiba:setup --demo $ADMIN_ARGS
fi

# ---------- লিংক, ক্যাশ, অনুমতি ----------
php artisan storage:link || true
php artisan optimize:clear
php artisan optimize
php artisan permission:cache-reset 2>/dev/null || true
chmod -R u+rwX,go+rX storage bootstrap/cache 2>/dev/null || true

# ---------- ওয়েব ফোল্ডারে পাবলিক ফাইল ----------
mkdir -p "$DOCROOT"
cp -a public/build/. "$DOCROOT/build/" 2>/dev/null || { mkdir -p "$DOCROOT/build"; cp -a public/build/. "$DOCROOT/build/"; }
for f in sw.js manifest.webmanifest favicon.ico robots.txt .htaccess; do
  [ -f "public/$f" ] && cp -f "public/$f" "$DOCROOT/$f" || true
done
for d in fonts icons; do
  [ -d "public/$d" ] && mkdir -p "$DOCROOT/$d" && cp -a "public/$d/." "$DOCROOT/$d/" || true
done

# index.php — অ্যাপের দিকে রাস্তা দেখায় (আগে থেকে থাকলে হাত দিই না)
if [ ! -f "$DOCROOT/index.php" ]; then
  {
    echo '<?php'
    echo 'define("LARAVEL_START", microtime(true));'
    echo "define('HIBA_BASE', '$APP_DIR');"
    echo 'if (file_exists($m = HIBA_BASE."/storage/framework/maintenance.php")) { require $m; }'
    echo 'require HIBA_BASE."/vendor/autoload.php";'
    echo '$app = require_once HIBA_BASE."/bootstrap/app.php";'
    echo '$app->handleRequest(\Illuminate\Http\Request::capture());'
  } > "$DOCROOT/index.php"
  echo "✓ $DOCROOT/index.php লেখা হয়েছে"
else
  echo "✓ index.php আগেই আছে — হাত দেওয়া হয়নি"
fi

# ---------- যাচাই ----------
echo ""
echo "🔎 যাচাই"
php artisan --version | sed 's/^/   /'
if [ -n "$SITE_URL" ]; then
  CODE="$(curl -s -o /dev/null -w '%{http_code}' --max-time 20 "$SITE_URL" 2>/dev/null || true)"
  echo "   $SITE_URL → HTTP ${CODE:-000}"
fi
echo ""
echo "✅ প্রথম সেটআপ শেষ!"
echo ""
echo "   লগইন:  admin@hiba.test  /  secret123   ← এখনই বদলে নিন"
echo "   এখন থেকে আপডেট:   bash bin/deploy.sh"
