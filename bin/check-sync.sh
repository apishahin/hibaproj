#!/usr/bin/env bash
# =====================================================================
#  হীবা — "লোকাল আর GitHub রিপো হুবহু এক কি না" যাচাই করার স্ক্রিপ্ট
#
#  চালান (প্রজেক্ট ফোল্ডারে, যেখানে artisan আছে):
#     bash bin/check-sync.sh
#
#  কিছু বদলায় না — শুধু দেখে জানায়। ইন্টারনেট লাগে (origin/main তুলনা করে)।
#
#  ফলাফল পড়ার নিয়ম:
#     ✅ সবুজ  = লোকাল ফাইল, আপনার কমিট আর GitHub — তিনটিই এক
#     ℹ️  বাদ    = ইচ্ছাকৃতভাবে গিটের বাইরে (.env, backups, .hiba-backup …)
#     ⚠️  বাকি   = লোকালে আছে কিন্তু পুশ হয়নি  →  bash bin/push.sh "বার্তা"
# =====================================================================
set -uo pipefail

cd "$(dirname "${BASH_SOURCE[0]}")/.." || exit 1
[ -f artisan ] || { echo "❌ প্রজেক্ট ফোল্ডারে নয় (artisan নেই): $(pwd)"; exit 1; }

if command -v git >/dev/null 2>&1; then :; else echo "❌ git পাওয়া যায়নি"; exit 1; fi
if ! git rev-parse --git-dir >/dev/null 2>&1; then
  echo "❌ এখানে git রিপো নেই। আগে:  git init -b main && git remote add origin https://github.com/apishahin/hibaproj.git"; exit 1
fi

BRANCH="$(git symbolic-ref --short -q HEAD || echo main)"
echo ""
echo "======================================"
echo " লোকাল ↔ GitHub তুলনা — apishahin/hibaproj"
echo "======================================"
echo "   ফোল্ডার : $(pwd)"
echo "   শাখা    : $BRANCH"
echo "   রিমোট   : $(git remote get-url origin 2>/dev/null || echo '(নেই)')"

echo ""
echo "⬇️  ১) GitHub-এর হালনাগাদ তথ্য আনা হচ্ছে…"
if git fetch -q origin "$BRANCH" 2>/dev/null; then
  echo "   ✓ origin/$BRANCH পাওয়া গেছে ($(git rev-parse --short FETCH_HEAD 2>/dev/null))"
  HAVE_REMOTE=1
else
  echo "   ⚠️  fetch হয়নি (ইন্টারনেট / টোকেন / রিমোট ঠিকানা দেখুন) — শুধু লোকাল-কমিট মিলিয়ে দেখানো হচ্ছে"
  HAVE_REMOTE=0
fi

STATUS=0

echo ""
echo "📤 ২) কমিট হয়ে গেছে কিন্তু GitHub-এ যায়নি (পুশ বাকি)"
if [ "$HAVE_REMOTE" = "1" ]; then
  AHEAD="$(git rev-list --count "origin/$BRANCH..HEAD" 2>/dev/null || echo 0)"
  BEHIND="$(git rev-list --count "HEAD..origin/$BRANCH" 2>/dev/null || echo 0)"
  if [ "$AHEAD" = "0" ]; then
    echo "   ✅ শূন্য — সব কমিট পুশ হয়ে গেছে"
  else
    echo "   ⚠️  $AHEAD টি কমিট পুশ হয়নি:"
    git log --oneline "origin/$BRANCH..HEAD" | sed 's/^/      /'
    STATUS=1
  fi
  [ "$BEHIND" != "0" ] && { echo "   ⚠️  GitHub-এ $BEHIND টি নতুন কমিট আছে — আগে: git pull --rebase origin $BRANCH"; STATUS=1; }
else
  echo "   (যাচাই করা যায়নি — ইন্টারনেট নেই)"
fi

echo ""
echo "✍️  ৩) লোকালে বদল হয়েছে কিন্তু কমিট হয়নি"
MOD="$(git diff --name-only | sed '/^$/d')"
STAGED="$(git diff --cached --name-only | sed '/^$/d')"
if [ -z "$MOD" ] && [ -z "$STAGED" ]; then
  echo "   ✅ শূন্য — ডিস্কের ট্র্যাকড ফাইল হুবহু কমিটের মতো"
else
  [ -n "$STAGED" ] && { echo "   ⚠️  স্টেজে আছে (কমিট হয়নি):"; echo "$STAGED" | sed 's/^/      · /'; }
  [ -n "$MOD" ] && { echo "   ⚠️  বদলেছে (কমিট হয়নি):"; echo "$MOD" | sed 's/^/      · /'; }
  STATUS=1
fi

echo ""
echo "🆕 ৪) নতুন ফাইল — এখনো গিটে যোগ হয়নি"
UNTRACKED="$(git ls-files --others --exclude-standard | sed '/^$/d')"
if [ -z "$UNTRACKED" ]; then
  echo "   ✅ শূন্য"
else
  N=$(echo "$UNTRACKED" | wc -l | tr -d ' ')
  echo "   ⚠️  $N টি ফাইল (push.sh চালালে যোগ হবে):"
  echo "$UNTRACKED" | head -15 | sed 's/^/      · /'
  [ "$N" -gt 15 ] && echo "      … আরও $((N - 15)) টি"
  STATUS=1
fi

echo ""
echo "🔐 ৫) গোপন ফাইল — ইচ্ছাকৃতভাবে গিটের বাইরে (থাকা ঠিক আছে)"
SECRETS="$(ls -d .env .env.backup* backups/*.sqlite database/*.sqlite composer.phar .hiba-backup hiba_update_v*.php 2>/dev/null | sed '/^$/d')"
if [ -z "$SECRETS" ]; then
  echo "   (কিছু নেই)"
else
  echo "$SECRETS" | sed 's/^/      ℹ️  /'
  LEAK="$(git ls-files | grep -E '(^|/)\.env$|\.env\.backup|\.sqlite$|^backups/|composer\.phar|^\.hiba-backup|^hiba_update_v' || true)"
  if [ -n "$LEAK" ]; then
    echo "   ❌ এর মধ্যে গিটে ঢুকে গেছে:"
    echo "$LEAK" | sed 's/^/      · /'
    STATUS=1
  else
    echo "   ✅ কোনোটিই গিটে ঢোকেনি"
  fi
fi

echo ""
echo "📦 ৬) দরকারি বিল্ড ফাইল (manifest-এ যেগুলো আছে)"
if [ -f public/build/manifest.json ] && command -v php >/dev/null 2>&1; then
  php -r '
    $m = json_decode(file_get_contents("public/build/manifest.json"), true) ?: [];
    $ok = true;
    foreach ($m as $k => $v) {
      if (empty($v["file"])) continue;
      $p = "public/build/" . $v["file"];
      if (!is_file($p)) { echo "      ❌ নেই: $p\n"; $ok = false; }
    }
    echo $ok ? "   ✅ সব উপস্থিত\n" : "";
  '
  CNT=$(ls public/build/assets 2>/dev/null | wc -l | tr -d ' ')
  echo "   assets ফোল্ডারে ফাইল: $CNT (বেশি হলে পুরোনো বিল্ড জমেছে)"
else
  echo "   (manifest বা php পাওয়া যায়নি)"
fi

echo ""
echo "📄 ৭) রিপোতে মোট ফাইল: $(git ls-files | wc -l | tr -d ' ')  ·  VERSION: $(cat VERSION 2>/dev/null || echo '?')"
echo "   সর্বশেষ কমিট: $(git log --oneline -1 2>/dev/null | cut -c1-60)"

echo ""
echo "--------------------------------------"
if [ "$STATUS" = "0" ] && [ "$HAVE_REMOTE" = "1" ]; then
  echo " ✅ লোকাল = কমিট = GitHub  (same to same)"
elif [ "$HAVE_REMOTE" = "1" ]; then
  echo " ⚠️  মিল নেই — উপরের ⚠️ / ❌ দেখুন।"
  echo "     সব ঠিক করতে:   bash bin/push.sh \"বার্তা\""
else
  echo " ℹ️  ইন্টারনেট ছাড়া পুরো তুলনা সম্ভব নয় — উপরের লোকাল অংশ দেখুন।"
fi
echo "--------------------------------------"
echo ""
exit $STATUS
