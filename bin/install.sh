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
# Explicit path wins, then existing .env; fresh installs safely use this repo's public/.
env_docroot="$(grep -m1 '^HIBA_DOCROOT=' .env 2>/dev/null | cut -d= -f2- | tr -d '\r' || true)"
env_docroot="${env_docroot%\"}"
env_docroot="${env_docroot#\"}"
env_docroot="${env_docroot%\'}"
env_docroot="${env_docroot#\'}"
if [ -n "${HIBA_DOCROOT:-}" ]; then
  DOCROOT="$HIBA_DOCROOT"
elif [ -n "$env_docroot" ]; then
  DOCROOT="$env_docroot"
else
  DOCROOT="$APP_DIR/public"
fi
mkdir -p "$DOCROOT"
DOCROOT="$(cd "$DOCROOT" && pwd -P)"
APP_PUBLIC="$(cd "$APP_DIR/public" && pwd -P)"
APP_REAL="$(cd "$APP_DIR" && pwd -P)"
[ "$DOCROOT" != "$APP_REAL" ] || { echo "❌ Document Root Laravel project root হতে পারবে না; public/ দিন"; exit 1; }
SHARED_ROOT="$(cd "$HOME" && pwd -P)/public_html"
ALLOW_SHARED="${HIBA_ALLOW_SHARED_DOCROOT:-$(grep -m1 '^HIBA_ALLOW_SHARED_DOCROOT=' .env 2>/dev/null | cut -d= -f2- | tr -d '\r\"' || true)}"
if [ "$DOCROOT" = "$SHARED_ROOT" ] && [ "$ALLOW_SHARED" != "true" ]; then
  echo "❌ HIBA_DOCROOT account-এর shared public_html। অন্য ডোমেইন অক্ষত রাখতে থামানো হলো।"
  echo "   .env-এ HIBA_DOCROOT=$APP_PUBLIC দিন, অথবা ইচ্ছাকৃত shared root হলে HIBA_ALLOW_SHARED_DOCROOT=true দিন।"
  exit 1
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

if grep -q '^HIBA_DOCROOT=' .env; then
  if [ -z "$(grep -m1 '^HIBA_DOCROOT=' .env | cut -d= -f2- | tr -d '\r\"')" ]; then
    sed -i "s|^HIBA_DOCROOT=.*|HIBA_DOCROOT=$DOCROOT|" .env
  fi
else
  printf "HIBA_DOCROOT=%s\n" "$DOCROOT" >> .env
fi

SITE_URL="$(grep -E '^APP_URL=' .env | cut -d= -f2- | tr -d '"\r')"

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
APP_PUBLIC="$(cd "$APP_DIR/public" && pwd -P)"
DOCROOT="$(cd "$DOCROOT" && pwd -P)"
if [ "$DOCROOT" = "$APP_PUBLIC" ]; then
  echo "✓ Document Root অ্যাপের নিজস্ব public/ — কপি/ওভাররাইট বা wrapper তৈরি করা হলো না"
else
  mkdir -p "$DOCROOT/build"
  cp -a public/build/. "$DOCROOT/build/"
  for f in sw.js manifest.webmanifest favicon.ico robots.txt .htaccess; do
    [ -f "public/$f" ] && cp -f "public/$f" "$DOCROOT/$f" || true
  done
  for d in fonts icons; do
    [ -d "public/$d" ] && mkdir -p "$DOCROOT/$d" && cp -a "public/$d/." "$DOCROOT/$d/" || true
  done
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
    echo "✓ $DOCROOT/index.php আগে থেকেই আছে — হাত দেওয়া হয়নি"
  fi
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
if [ "$SEED_MODE" = "none" ]; then
  echo "   লগইন:  উপরে দেখানো ইমেইল ও পাসওয়ার্ড (hiba:setup যা বানিয়েছে)"
else
  echo "   লগইন:  admin@hiba.test  /  password   ← ডেমো, এখনই বদলে নিন"
fi
echo "   ✓ APP_KEY ইনস্টলেশনের সময় তৈরি হয়েছে — এটি পরে বদলাবেন না"
echo "   এখন থেকে আপডেট:   bash bin/deploy.sh"
