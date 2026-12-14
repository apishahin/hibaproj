#!/usr/bin/env bash
# =====================================================================
#  হীবা — লোকাল থেকে GitHub-এ পুশ  (রিপো: apishahin/hibaproj)
#  চালান:   bash bin/push.sh "v25.9.1 — সংক্ষিপ্ত বর্ণনা"
#  অথবা:    bash bin/push.sh            (মেসেজ জিজ্ঞেস করবে)
#
#  কী করে:  .env/ডেটাবেজ/ব্যাকআপ গিটে যাবে না (যাচাই করে) → কমিট → পুশ
#  রিপো কাঠামো: Laravel রুটই = রিপো রুট (ফ্ল্যাট, app/ ভেতরে নয়)
# =====================================================================
set -euo pipefail

APP_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$APP_DIR"

REMOTE_URL="https://github.com/apishahin/hibaproj.git"
BRANCH="${HIBA_BRANCH:-main}"

if [ ! -d .git ]; then
  echo "❌ এখানে git রিপো নেই: $APP_DIR"
  echo "   চালান:  git init && git remote add origin $REMOTE_URL"
  exit 1
fi

# রিমোট ঠিক আছে তো? (ভুল রিপোতে পুশ হওয়া ঠেকাতে)
CURRENT_URL="$(git remote get-url origin 2>/dev/null || echo '')"
if [ "$CURRENT_URL" != "$REMOTE_URL" ]; then
  echo "🔧 রিমোট ঠিক করা হচ্ছে → $REMOTE_URL  (আগে: ${CURRENT_URL:-কিছুই না})"
  git remote remove origin 2>/dev/null || true
  git remote add origin "$REMOTE_URL"
fi

# ---------- ১) নিরাপত্তা যাচাই: গোপন ফাইল ঢুকছে কি? ----------
echo "🔐 ১) গোপন ফাইল যাচাই"
git add -A
DANGER="$(git diff --cached --name-only | grep -E '(^|/)\.env$|\.env\.backup|database\.sqlite$|(^|/)backups/|(^|/)vendor/|(^|/)node_modules/|hiba_update_v[0-9]' || true)"
if [ -n "$DANGER" ]; then
  echo "❌ এই ফাইলগুলো কমিটে ঢুকতে যাচ্ছে — থামানো হলো:"
  echo "$DANGER" | sed 's/^/     · /'
  echo ""
  echo "   সমাধান (একবারই লাগবে):"
  echo "     git rm -r --cached <ফাইল/ফোল্ডার> && git commit -m 'চিহ্নিত ফাইল বাদ'"
  exit 1
fi
echo "   ✅ .env, ডেটাবেজ, backup, vendor — কিছুই যাচ্ছে না"

# ---------- ২) কী বদলাল ----------
echo ""
echo "📝 ২) পরিবর্তনের সারসংক্ষেপ"
git diff --cached --stat | tail -12

# ---------- ৩) কমিট ----------
MSG="${1:-}"
if [ -z "$MSG" ]; then
  printf "কমিটের বর্ণনা (ফাঁকা রাখলে তারিখ বসবে): "
  read -r MSG || MSG=""
fi
[ -z "$MSG" ] && MSG="আপডেট $(date +%Y-%m-%d\ %H:%M)"

if git diff --cached --quiet; then
  echo ""
  echo "ℹ️  কমিট করার মতো নতুন পরিবর্তন নেই।"
else
  VERSION="$(cat VERSION 2>/dev/null || echo '-')"
  git commit -q -m "$MSG" -m "সংস্করণ: $VERSION · $(date +%Y-%m-%d\ %H:%M)"
  echo ""
  echo "✅ কমিট হয়েছে: $(git log --oneline -1)"
fi

# ---------- ৪) পুশ ----------
echo ""
echo "⬆️  ৪) পুশ → $REMOTE_URL ($BRANCH)"
git fetch -q origin 2>/dev/null || true
if git push origin "HEAD:$BRANCH" 2>&1 | tail -6; then
  echo ""
  echo "✅ পুশ সম্পন্ন!"
  echo "   রিপো: https://github.com/apishahin/hibaproj"
  echo ""
  echo "এখন সার্ভারে আপডেট করতে:"
  echo "   ssh … cd ~/domains/aabaz.com/hibaproj && bash bin/deploy.sh"
else
  echo ""
  echo "⚠️  পুশ হয়নি। সম্ভাব্য কারণ ও সমাধান:"
  echo "   · পাসওয়ার্ড/টোকেন চাইছে → GitHub → Settings → Developer settings →"
  echo "     Personal access tokens (classic) → repo স্কোপ দিয়ে টোকেন বানান,"
  echo "     পাসওয়ার্ডের জায়গায় টোকেনটাই দিন।"
  echo "   · রিমোটে নতুন কমিট আছে → git pull --rebase origin $BRANCH তারপর আবার"
  exit 1
fi
