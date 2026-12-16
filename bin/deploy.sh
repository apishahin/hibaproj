#!/usr/bin/env bash
# Hiba — safe GitHub-to-cPanel deployment (run from the cloned project root)
set -Eeuo pipefail
export PATH="$HOME/bin:$PATH"

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd -P)"
REPO_DIR="$APP_DIR"
cd "$APP_DIR"
[ -f .env ] || { echo "❌ .env নেই — আগে bin/install.sh চালান"; exit 1; }
[ -f vendor/autoload.php ] || { echo "❌ vendor নেই — আগে Composer install করুন"; exit 1; }

# Read a simple KEY=value line without sourcing the secret-bearing .env file.
envval() {
  local value
  value="$(grep -m1 -E "^$1=" .env 2>/dev/null | cut -d= -f2- | tr -d '\r' || true)"
  value="${value%\"}"; value="${value#\"}"
  value="${value%\'}"; value="${value#\'}"
  printf '%s' "$value"
}

APP_URL="$(envval APP_URL)"
DOCROOT="${HIBA_DOCROOT:-$(envval HIBA_DOCROOT)}"
[ -n "$DOCROOT" ] || DOCROOT="$APP_DIR/public"
APP_REAL="$(cd "$APP_DIR" && pwd -P)"
APP_PUBLIC="$(cd "$APP_DIR/public" && pwd -P)"

# Never deploy into the Laravel project root or the account-wide shared public_html by accident.
DOCROOT="$(mkdir -p "$DOCROOT" && cd "$DOCROOT" && pwd -P)"
[ "$DOCROOT" != "$APP_REAL" ] || { echo "❌ Document Root প্রজেক্ট রুট হতে পারে না; public/ দিন"; exit 1; }
SHARED_ROOT="$(cd "$HOME" && pwd -P)/public_html"
ALLOW_SHARED="${HIBA_ALLOW_SHARED_DOCROOT:-$(envval HIBA_ALLOW_SHARED_DOCROOT)}"
if [ "$DOCROOT" = "$SHARED_ROOT" ] && [ "$ALLOW_SHARED" != "true" ]; then
  echo "❌ HIBA_DOCROOT shared public_html-এ নির্দেশ করছে। অন্য ডোমেইন সুরক্ষিত রাখতে deploy বন্ধ।"
  echo "   .env-এ HIBA_DOCROOT=$APP_PUBLIC সেট করুন।"
  exit 1
fi

STAMP="$(date +%Y%m%d-%H%M%S)"
BACKUP_DIR="$APP_DIR/.backups"
mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR" 2>/dev/null || true
MYSQL_CNF=""
SITE_DOWN=0
cleanup() {
  [ -z "$MYSQL_CNF" ] || rm -f -- "$MYSQL_CNF"
  if [ "$SITE_DOWN" -eq 1 ]; then
    echo "🟢 deploy শেষে সাইট আবার চালু করছি"
    php artisan up || true
  fi
}
trap cleanup EXIT

printf '🚀 Hiba deploy — %s\n   app: %s\n   web: %s\n' "$STAMP" "$APP_DIR" "$DOCROOT"

# Clear stale config cache so the backup targets the database specified by this app's .env.
php artisan config:clear

# ---------- 1) Back up the active database before changing code ----------
echo "📦 ১) ডেটাবেজ ব্যাকআপ"
DB_DRIVER="$(envval DB_CONNECTION)"
case "$DB_DRIVER" in
  sqlite)
    SQLITE_FILE="$(envval DB_DATABASE)"
    [ -n "$SQLITE_FILE" ] || SQLITE_FILE="$APP_DIR/database/database.sqlite"
    case "$SQLITE_FILE" in /*) ;; *) SQLITE_FILE="$APP_DIR/$SQLITE_FILE" ;; esac
    [ -f "$SQLITE_FILE" ] || { echo "❌ SQLite ফাইল নেই: $SQLITE_FILE"; exit 1; }
    cp -p -- "$SQLITE_FILE" "$BACKUP_DIR/db-$STAMP.sqlite"
    BACKUP_FILE="$BACKUP_DIR/db-$STAMP.sqlite"
    ;;
  mysql|mariadb)
    DUMP_BIN="$(command -v mysqldump || command -v mariadb-dump || true)"
    [ -n "$DUMP_BIN" ] || { echo "❌ mysqldump/mariadb-dump নেই; deploy করা হয়নি। Hosting-এ dump utility চালু করুন।"; exit 1; }
    command -v gzip >/dev/null 2>&1 || { echo "❌ gzip নেই; MySQL backup করা যায়নি, deploy শুরু করা হয়নি।"; exit 1; }
    DB_NAME="$(envval DB_DATABASE)"
    [ -n "$DB_NAME" ] || { echo "❌ .env-এ DB_DATABASE নেই; deploy করা হয়নি।"; exit 1; }
    MYSQL_CNF="$BACKUP_DIR/.mysql-client-$STAMP.cnf"
    php bin/mysql-backup-config.php "$MYSQL_CNF"
    BACKUP_FILE="$BACKUP_DIR/db-$STAMP.sql.gz"
    TEMP_DUMP="$BACKUP_DIR/.db-$STAMP.sql.gz.part"
    "$DUMP_BIN" --defaults-extra-file="$MYSQL_CNF" --single-transaction --quick --skip-lock-tables "$DB_NAME" | gzip -c > "$TEMP_DUMP"
    [ -s "$TEMP_DUMP" ] || { echo "❌ MySQL backup খালি; deploy করা হয়নি।"; exit 1; }
    chmod 600 "$TEMP_DUMP"
    mv -- "$TEMP_DUMP" "$BACKUP_FILE"
    rm -f -- "$MYSQL_CNF"
    MYSQL_CNF=""
    ;;
  *)
    echo "❌ অচেনা DB_CONNECTION='$DB_DRIVER'; deploy বন্ধ রাখা হলো।"
    exit 1
    ;;
esac
[ -s "$BACKUP_FILE" ] || { echo "❌ ব্যাকআপ তৈরি হয়নি; deploy করা হয়নি।"; exit 1; }
chmod 600 "$BACKUP_FILE" 2>/dev/null || true
echo "   ✅ ব্যাকআপ: $BACKUP_FILE"
git -C "$REPO_DIR" rev-parse --short HEAD > "$BACKUP_DIR/commit-$STAMP.txt" 2>/dev/null || true
# Keep only the five latest database backups.
find "$BACKUP_DIR" -maxdepth 1 -type f \( -name 'db-*.sqlite' -o -name 'db-*.sql.gz' \) -printf '%T@ %p\n' \
  | sort -nr | tail -n +6 | sed 's/^[^ ]* //' | xargs -r rm -f --

# ---------- 2) Fetch pushed code; refuse to overwrite server-side edits ----------
echo "⬇️  ২) GitHub থেকে কোড যাচাই"
git config --global --add safe.directory "$REPO_DIR" 2>/dev/null || true
if [ -n "$(git status --porcelain --untracked-files=no)" ]; then
  echo "❌ সার্ভারের tracked code-এ local পরিবর্তন আছে; reset করা হবে না। আগে যাচাই করুন।"
  exit 1
fi
OLD_HEAD="$(git rev-parse HEAD)"
git fetch --prune origin
BRANCH="$(git rev-parse --abbrev-ref HEAD)"
TARGET_REF="origin/$BRANCH"
git show-ref --verify --quiet "refs/remotes/$TARGET_REF" || { echo "❌ origin/$BRANCH পাওয়া যায়নি; deploy বন্ধ।"; exit 1; }
NEW_HEAD="$(git rev-parse "$TARGET_REF")"
read -r AHEAD BEHIND < <(git rev-list --left-right --count "HEAD...$TARGET_REF")
if [ "$AHEAD" -gt 0 ]; then
  echo "❌ সার্ভারে $AHEAD টি local-only commit আছে; কোনো reset করা হয়নি। আগে GitHub-এ push/পর্যালোচনা করুন।"
  exit 1
fi
if [ "$OLD_HEAD" = "$NEW_HEAD" ]; then
  echo "   নতুন commit নেই ($(git log -1 --format='%h %s'))"
else
  echo "   GitHub-এর নতুন commit: $(git log -1 --format='%h %s' "$TARGET_REF")"
  git diff --name-only "$OLD_HEAD" "$NEW_HEAD" | sed 's/^/     · /' | head -25
fi

# ---------- 3) Maintenance mode, then replace code while the site is down ----------
php artisan down --render="errors/503" 2>/dev/null || php artisan down || true
SITE_DOWN=1
git reset --hard "$TARGET_REF"

# ---------- 4) Dependencies and non-destructive migrations ----------
NEED_COMPOSER=0
[ -f vendor/autoload.php ] || NEED_COMPOSER=1
if [ "$OLD_HEAD" != "$NEW_HEAD" ] && ! git diff --quiet "$OLD_HEAD" "$NEW_HEAD" -- composer.json composer.lock 2>/dev/null; then
  NEED_COMPOSER=1
fi
if [ "$NEED_COMPOSER" -eq 1 ]; then
  echo "🧩 Composer install"
  COMPOSER_MEMORY_LIMIT=-1 composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader
fi

echo "🗄  ৪) php artisan migrate --force"
php artisan migrate --force

# ---------- 5) Rebuild Laravel caches ----------
echo "⚡ ৫) Cache, storage link, permission cache"
php artisan storage:link || true
php artisan optimize:clear
php artisan optimize
php artisan permission:cache-reset 2>/dev/null || true

# ---------- 6) Public assets, safely handling a docroot equal to public/ ----------
CURRENT_PUBLIC="$(cd "$APP_DIR/public" && pwd -P)"
CURRENT_DOCROOT="$(cd "$DOCROOT" && pwd -P)"
if [ "$CURRENT_DOCROOT" = "$CURRENT_PUBLIC" ]; then
  echo "🌐 Document Root অ্যাপের public/ — একই ফোল্ডারে কপি/ডিলিট বাদ (CSS/JS অক্ষত)"
else
  echo "🌐 আলাদা Hiba web-root-এ public ফাইল আপডেট"
  mkdir -p "$DOCROOT/build"
  cp -a "$APP_DIR/public/build/." "$DOCROOT/build/"
  for f in sw.js manifest.webmanifest favicon.ico robots.txt .htaccess; do
    [ -f "$APP_DIR/public/$f" ] && cp -f "$APP_DIR/public/$f" "$DOCROOT/$f" || true
  done
  for d in fonts icons; do
    [ -d "$APP_DIR/public/$d" ] && mkdir -p "$DOCROOT/$d" && cp -a "$APP_DIR/public/$d/." "$DOCROOT/$d/" || true
  done
fi

# Bring the site back before the HTTP probe.
php artisan up
SITE_DOWN=0

echo "🔎 ৭) Live check"
php artisan --version
if [ -n "$APP_URL" ]; then
  CODE="$(curl -s -o /dev/null -w '%{http_code}' --max-time 20 "$APP_URL" 2>/dev/null || true)"
  echo "   $APP_URL → HTTP ${CODE:-000}"
  case "$CODE" in 2*|3*) echo "   ✅ সাইট সাড়া দিচ্ছে";; *) echo "   ⚠️ HTTP $CODE — storage/logs/laravel.log দেখুন";; esac
fi

echo "✅ Deploy শেষ। ডেটাবেজ backup: $BACKUP_FILE"
