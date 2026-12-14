#!/usr/bin/env bash
# =====================================================================
#  হীবা — লোকাল প্রজেক্ট → GitHub (apishahin/hibaproj) ঠিকভাবে পুশ
#
#  চালান:  bash bin/sync-git.sh
#
#  যা করে:
#    ১) রিপো ঠিকানা যাচাই (hibaproj)
#    ২) গোপন/অদরকারি ফাইল গিট থেকে বাদ (.env.backup*, backups/, composer.phar)
#    ৩) পুরোনো বিল্ড ফাইল বাদ (manifest যা বলে শুধু সেগুলোই থাকবে)
#    ৪) কমিট + পুশ
# =====================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

REMOTE_URL="https://github.com/apishahin/hibaproj.git"
BRANCH="${HIBA_BRANCH:-main}"

echo "======================================"
echo " GitHub সিঙ্ক — apishahin/hibaproj"
echo "======================================"

# ---------- ০) গিট আছে? ----------
if [ ! -d .git ]; then
  echo "→ গিট রিপো নেই, তৈরি করছি"
  git init -q
  git branch -M main
fi
# HIBA_REMOTE দিলে সেটাই ব্যবহার হবে (টেস্টের জন্য), নাহলে আসল GitHub
TARGET_REMOTE="${HIBA_REMOTE:-$REMOTE_URL}"
if git remote get-url origin >/dev/null 2>&1; then
  CUR="$(git remote get-url origin)"
  if [ "$CUR" != "$TARGET_REMOTE" ]; then
    echo "🔧 রিমোট বদলাচ্ছি: $CUR → $TARGET_REMOTE"; git remote set-url origin "$TARGET_REMOTE"
  fi
else
  git remote add origin "$TARGET_REMOTE"
fi
echo "✓ রিমোট: $(git remote get-url origin)"

# কমিটের নাম/ইমেইল না থাকলে সেট করা (না হলে git কমিটই করে না)
if [ -z "$(git config user.name || true)" ] || [ -z "$(git config user.email || true)" ]; then
  git config user.name "apishahin"
  git config user.email "apishahin@users.noreply.github.com"
  echo "✓ git নাম/ইমেইল বসানো: apishahin"
fi

# ---------- ১) .gitignore নিশ্চিত ----------
echo ""
echo "🔐 ১) .gitignore কড়া করা"
for line in '.env.backup*' '/backups' '*.sqlite' '/composer.phar' '/.hiba-backup'; do
  grep -qxF "$line" .gitignore 2>/dev/null || echo "$line" >> .gitignore
done
echo "   ✓ .env.backup*, backups/, *.sqlite, composer.phar — সব বাদ"

# ---------- ২) গোপন/অদরকারি ফাইল গিট থেকে সরানো ----------
echo ""
echo "🧹 ২) আগে থেকে কমিট হয়ে থাকা গোপন ফাইল সরানো (ফাইল ডিস্কে থাকবে)"
REMOVED=0
for path in $(git ls-files | grep -E '^\.env\.backup|^backups/|^composer\.phar$|^\.env$|\.orig$' || true); do
  git rm -q --cached "$path" && echo "   · বাদ: $path" && REMOVED=1
done
[ "$REMOVED" = 0 ] && echo "   ✓ সরানোর মতো কিছু নেই"

# ---------- ৩) পুরোনো বিল্ড ফাইল ----------
echo ""
echo "🗑  ৩) পুরোনো বিল্ড ফাইল (manifest যেগুলো ব্যবহার করে না)"
if [ -f public/build/manifest.json ]; then
  KEEP="$(php -r '
$m = json_decode(file_get_contents("public/build/manifest.json"), true);
$keep = [];
foreach ($m as $v) {
  if (!empty($v["file"])) $keep[] = basename($v["file"]);
  foreach (($v["css"] ?? []) as $c) $keep[] = basename($c);
}
echo implode(" ", array_unique($keep));' 2>/dev/null || true)"
  if [ -n "$KEEP" ]; then
    COUNT=0
    for f in public/build/assets/*; do
      [ -f "$f" ] || continue
      base="$(basename "$f")"
      case " $KEEP " in
        *" $base "*) : ;;
        *) if git ls-files --error-unmatch "$f" >/dev/null 2>&1; then git rm -q --cached "$f"; fi; rm -f "$f"; COUNT=$((COUNT+1)) ;;
      esac
    done
    echo "   ✓ $COUNT পুরোনো ফাইল বাদ, দরকারি রাখা হয়েছে: $KEEP"
  fi
fi

# ---------- ৪) সব যোগ করে যাচাই ----------
echo ""
echo "✅ ৪) চূড়ান্ত যাচাই"
git add -A
DANGER="$(git diff --cached --name-status | grep -vE '^D' | grep -E '(^|/)\.env$|\.env\.backup|\.sqlite$|^backups/|^vendor/|^node_modules/|composer\.phar' | awk '{print $2}' || true)"
if [ -n "$DANGER" ]; then
  echo "❌ এই ফাইলগুলো এখনো ঢুকছে — থামানো হলো:"
  echo "$DANGER" | sed 's/^/   · /'
  exit 1
fi
echo "   ✓ .env / ডেটাবেজ / backup / vendor — কিছুই যাচ্ছে না"
git diff --cached --stat | tail -8

# ---------- ৫) কমিট ও পুশ ----------
echo ""
MSG="${1:-}"
if git diff --cached --quiet && git rev-parse HEAD >/dev/null 2>&1; then
  echo "ℹ️  কমিট করার নতুন কিছু নেই"
else
  [ -z "$MSG" ] && MSG="v25.9.1 — গেস্ট পপআপ সোর্স ফিক্স, লাইভ ডিপ্লয় স্ক্রিপ্ট, নিরাপত্তা পরিষ্কার"
  git commit -q -m "$MSG" -m "সংস্করণ: $(cat VERSION 2>/dev/null || echo '-')"
  echo "✓ কমিট: $(git log --oneline -1)"
fi

echo ""
echo "⬆️  পুশ → $REMOTE_URL ($BRANCH)"
if git push -u origin "$BRANCH" 2>&1 | tail -5; then
  echo ""
  echo "✅ পুশ সফল — https://github.com/apishahin/hibaproj"
  echo ""
  echo "এরপর সার্ভারে:"
  echo "   cd ~/domains/aabaz.com/hibaproj && bash bin/deploy.sh"
else
  echo ""
  echo "⚠️  পুশ হয়নি — সাধারণত টোকেন লাগে:"
  echo "   GitHub → Settings → Developer settings → Personal access tokens (classic)"
  echo "   → repo স্কোপ দিয়ে টোকেন → পাসওয়ার্ডের জায়গায় টোকেন দিন"
  exit 1
fi
