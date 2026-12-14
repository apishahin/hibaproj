#!/usr/bin/env bash
# =====================================================================
#  হীবা — গিট রিপো থেকে লাইভ আপডেট  (v25.9)
#  ফাইল:  bin/deploy.sh        চালান:  bash bin/deploy.sh
#  (প্রথমবারের সেটআপ আলাদা: bin/install.sh)
#
#  যা করে:  git pull → composer (বদলালে) → migrate → ক্যাশ → docroot → আবার চালু
#  যা কখনো মোছে না:  .env · database/database.sqlite · storage/app/public
#                    storage/logs · public_html/uploads
# =====================================================================
set -euo pipefail

# ---------- ০) জায়গা ঠিক করা ----------
APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"   # রিপো রুট = Laravel রুট
REPO_DIR="$APP_DIR"
cd "$APP_DIR"
[ -f .env ] || { echo "❌ .env নেই — আগে bash bin/install.sh চালান"; exit 1; }

envval() { grep -E "^$1=" .env 2>/dev/null | head -1 | cut -d= -f2- | tr -d '"' ; }
APP_URL="$(envval APP_URL)"
DOCROOT="${HIBA_DOCROOT:-$(envval HIBA_DOCROOT)}"
# ডকুমেন্ট-রুট না জানা থাকলে index.php-র পাশ থেকে অনুমান
[ -n "$DOCROOT" ] || DOCROOT="$(cd "$APP_DIR/.." && pwd)/public_html"

STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP_DIR="$APP_DIR/.backups"
mkdir -p "$BACKUP_DIR"

echo "🚀 হীবা আপডেট শুরু — $STAMP"
echo "   রিপো: $REPO_DIR"
echo "   অ্যাপ: $APP_DIR"
echo "   ওয়েব: $DOCROOT"
echo ""

# ---------- ১) ব্যাকআপ (কোড + ডেটাবেজ) ----------
echo "📦 ১) ব্যাকআপ"
if [ -f database/database.sqlite ]; then
  cp -f database/database.sqlite "$BACKUP_DIR/db-$STAMP.sqlite"
fi
git -C "$REPO_DIR" rev-parse --short HEAD > "$BACKUP_DIR/commit-$STAMP.txt" 2>/dev/null || true
# শেষ ৫টি ব্যাকআপ রাখি
ls -1t "$BACKUP_DIR"/db-*.sqlite 2>/dev/null | tail -n +6 | xargs -r rm -f
echo "   ডেটাবেজ: $BACKUP_DIR/db-$STAMP.sqlite ($(du -h "$BACKUP_DIR/db-$STAMP.sqlite" 2>/dev/null | cut -f1))"
echo ""

# ---------- ২) নতুন কোড — git pull ----------
echo "⬇️  ২) গিট থেকে নতুন কোড"
cd "$REPO_DIR"
git config --global --add safe.directory "$REPO_DIR" 2>/dev/null || true
OLD_HEAD="$(git rev-parse HEAD)"
git fetch --prune origin
BRANCH="$(git rev-parse --abbrev-ref HEAD)"
git reset --hard "origin/$BRANCH"          # লোকাল বদল থাকলে তা বাদ, রিপোই সত্য
NEW_HEAD="$(git rev-parse HEAD)"
php artisan down --render="errors.503" 2>/dev/null || php artisan down || true
trap 'echo "🟢 শেষ ধাপে সাইট আবার চালু"; php artisan up || true' EXIT

if [ "$OLD_HEAD" = "$NEW_HEAD" ]; then
  echo "   নতুন কমিট নেই ($(git log -1 --format='%h %s'))"
else
  echo "   আপডেট: $(git log -1 --format='%h %s')"
  git diff --name-only "$OLD_HEAD" "$NEW_HEAD" | sed 's/^/     · /' | head -25
fi
cd "$APP_DIR"
echo ""

# ---------- ৩) নির্ভরতা (শুধু দরকার হলে) ----------
echo "🧩 ৩) নির্ভরতা"
NEED_COMPOSER=0
[ -f vendor/autoload.php ] || NEED_COMPOSER=1
if [ "$OLD_HEAD" != "$NEW_HEAD" ] && ! git -C "$REPO_DIR" diff --quiet "$OLD_HEAD" "$NEW_HEAD" -- composer.json composer.lock 2>/dev/null; then
  NEED_COMPOSER=1
fi
if [ "$NEED_COMPOSER" = "1" ]; then
  echo "   composer install চলছে…"
  COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
else
  echo "   নির্ভরতা অপরিবর্তিত — composer বাদ"
fi
echo ""

# ---------- ৪) ডেটাবেজ ----------
echo "🗄  ৪) মাইগ্রেশন"
if [ ! -f database/database.sqlite ] && grep -q "^DB_CONNECTION=sqlite" .env; then
  touch database/database.sqlite
  echo "   নতুন SQLite ফাইল — প্রথমবার সিড করা হচ্ছে…"
  php artisan migrate --force --seed
else
  php artisan migrate --force
fi
echo ""

# ---------- ৫) ক্যাশ ----------
echo "⚡ ৫) ক্যাশ ও লিংক"
php artisan storage:link || true
php artisan optimize:clear
php artisan optimize
php artisan permission:cache-reset 2>/dev/null || true
echo ""

# ---------- ৬) ডকুমেন্ট-রুটের পাবলিক ফাইল ----------
echo "🌐 ৬) ওয়েব ফোল্ডার (CSS/JS)"
if [ -d "$DOCROOT" ]; then
  # کوড আপডেট হলেই শুধু নয় — প্রতিবারই মিলিয়ে নিই (ক্যাশ নাম বদলায়)
  find "$DOCROOT/build" -mindepth 1 -delete 2>/dev/null || true
  mkdir -p "$DOCROOT/build"
  cp -a public/build/. "$DOCROOT/build/"
  for f in sw.js manifest.webmanifest favicon.ico robots.txt; do
    [ -f "public/$f" ] && cp -f "public/$f" "$DOCROOT/$f" || true
  done
  for d in fonts icons; do
    [ -d "public/$d" ] && mkdir -p "$DOCROOT/$d" && cp -a "public/$d/." "$DOCROOT/$d/" || true
  done
  echo "   ✅ $DOCROOT আপডেট হয়েছে"
else
  echo "   ⚠️ ডকুমেন্ট-রুট পাওয়া যায়নি: $DOCROOT"
  echo "      .env-এ  HIBA_DOCROOT=/আসল/পাথ  বসান, নাহলে নিজে কপি করুন:"
  echo "      cp -a public/build/. <DOCROOT>/build/"
fi
echo ""

# ---------- ৭) যাচাই ----------
echo "🔎 ৭) যাচাই"
php artisan --version | sed 's/^/   /'
if [ -n "$APP_URL" ]; then
  CODE="$(curl -s -o /dev/null -w '%{http_code}' --max-time 15 "$APP_URL" 2>/dev/null || true)"
  CODE="${CODE:-000}"
  echo "   $APP_URL → HTTP $CODE"
  case "$CODE" in 2*|3*) echo "   ✅ সাইট সাড়া দিচ্ছে";; *) echo "   ⚠️ সাইট সাড়া দিচ্ছে না — storage/logs/laravel.log দেখুন";; esac
fi
echo ""
echo "✅ আপডেট শেষ। ব্যাকআপ: $BACKUP_DIR/db-$STAMP.sqlite"
