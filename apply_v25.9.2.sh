#!/usr/bin/env bash
# =====================================================================
#  হীবা — v25.9.2 এ উন্নীত করার স্ক্রিপ্ট
#
#  v25.9.2-এ যা যোগ (দুটো ফেল করা টেস্টের কারণ ছিল):
#     · resources/css/app.css প্যাকেজে বসে (আগে বাদ পড়ায় পুরোনো CSS রয়ে যেত → ১টি টেস্ট ফেল)
#     · phpunit.xml-এ APP_FALLBACK_LOCALE=en (আপনার .env-এ bn থাকলে trans('ui') খালি
#       অ্যারে ফেরাত → TranslationDictionaryTest ফেল)। এই স্ক্রিপ্ট .env-ও ঠিক করে দেয়।  (Linux/Mac টার্মিনালের জন্য)
#
#  চালান (আপনার লোকাল প্রজেক্টের ভেতরে, যেখানে artisan আছে):
#     bash apply_v25.9.1.sh
#
#  আগে যা করবেন (উইন্ডোজে):
#     1) পুরো প্রজেক্টের কপি/জিপ — "ব্যাকআপ" ফোল্ডারে রাখুন
#     2) hiba_update_v25.9.php নামিয়ে প্রজেক্টের ভেতরে রাখুন
#     3) Git Bash খুলে এই ফাইলটা চালান
#
#  এই স্ক্রিপ্ট deb: ইনস্টলার চালায় না, git-এ কিছু করে না — শুধু ফাইল বসায়।
# =====================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$APP_DIR"

PKG="${1:-hiba_update_v25.9.php}"
[ -f "$PKG" ] || { echo "❌ $PKG পাওয়া যায়নি — এই স্ক্রিপ্টের পাশে রাখুন"; exit 1; }
command -v php >/dev/null || { echo "❌ PHP কমান্ড পাওয়া যায়নি (PATH-এ php দিন)"; exit 1; }

echo "🛡  ১) নিজস্ব ব্যাকআপ (গিটের বাইরে, .hiba-backup)"
STAMP="$(date +%Y%m%d-%H%M%S)"
BK=".hiba-backup/$STAMP"
mkdir -p "$BK"
for d in app bootstrap config database lang public resources routes tests bin; do
  [ -e "$d" ] && cp -a "$d" "$BK/" 2>/dev/null || true
done
cp -a .env "$BK/.env.copy" 2>/dev/null || true
for f in composer.json composer.lock VERSION .env.example .gitignore; do
  [ -f "$f" ] && cp -a "$f" "$BK/" 2>/dev/null || true
done
echo "   ব্যাকআপ: $BK ($(du -sh "$BK" 2>/dev/null | cut -f1))"

echo ""
echo "📦 ২) প্যাকেজ থেকে ফাইল বসানো (ডেটাবেজ/.env ছোঁয়া হবে না)"
php "$PKG" --keep-db --yes 2>/dev/null || php "$PKG" --keep-db || {
  echo "⚠️  ইনস্টলার নিজে চালাতে পারেনি — নিচের ম্যানুয়াল পথ ব্যবহার করুন"; }


echo ""
echo "🩹 ২.৫) .env-এর ভাষা-সেটিং ঠিক করা (যদি ভুল থাকে)"
python3 - <<'PYX' 2>/dev/null || php -r '
$f = ".env"; if (!is_file($f)) { exit; }
$s = file_get_contents($f);
if (!preg_match("/^APP_FALLBACK_LOCALE\s*=\s*(en|bn)\s*$/m", $s, $m)) { exit; }
if (strtolower($m[1]) !== "bn") { exit; }
$s = preg_replace("/^APP_FALLBACK_LOCALE\s*=\s*bn\s*$/m", "APP_FALLBACK_LOCALE=en", $s);
file_put_contents($f, $s);
echo "   ✓ APP_FALLBACK_LOCALE bn -> en (bangla dictionary khali, fallback bn holey trans(ui) khali ashey)\n";
'
import io,re
try:
    s=io.open('.env',encoding='utf-8').read()
    m=re.search(r'^APP_FALLBACK_LOCALE\s*=\s*(\w+)\s*$', s, re.M)
    if m and m.group(1).lower()=='bn':
        s=re.sub(r'^APP_FALLBACK_LOCALE\s*=\s*bn\s*$','APP_FALLBACK_LOCALE=en',s,flags=re.M)
        io.open('.env','w',encoding='utf-8').write(s)
        print('   ✓ APP_FALLBACK_LOCALE bn -> en')
except FileNotFoundError:
    pass
PYX

echo ""
echo "🧹 ৩) পুরোনো ক্যাশ পরিষ্কার"
php artisan optimize:clear 2>/dev/null || echo "   (artisan এখনো চলছে না — vendor দেখুন)"

echo ""
echo "🔍 ৪) যাচাই"
php -r 'echo "   PHP ", PHP_VERSION, PHP_EOL;'
cat VERSION 2>/dev/null | sed 's/^/   VERSION: /'
for f in bin/install.sh bin/deploy.sh bin/push.sh resources/js/guest-auth.js \
         resources/views/errors/503.blade.php app/Support/FakerShim.php \
         app/Console/Commands/SetupFreshCommand.php; do
  [ -f "$f" ] && echo "   ✅ $f" || echo "   ❌ নেই: $f"
done

echo ""
echo "✅ ফাইল বসানো শেষ।"
echo "   এখন চালান:   bash bin/sync-git.sh"
echo "   (সেটা গোপন ফাইল বাদ দিয়ে GitHub রিপো ঠিক করবে)"
