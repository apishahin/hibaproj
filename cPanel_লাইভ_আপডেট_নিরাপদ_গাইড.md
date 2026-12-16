# Hiba — লোকাল → GitHub → cPanel লাইভ আপডেট (নিরাপদ পদ্ধতি)

এই গাইডটি `apishahin/hibaproj` রিপোর ফ্ল্যাট Laravel কাঠামো এবং এই cPanel সেটআপের জন্য।

## এই সার্ভারের নিশ্চিত পথ

- Laravel/Git root: `/home/kuvaacskks/hiba.aabaz.com`
- Hiba subdomain Document Root: `/home/kuvaacskks/hiba.aabaz.com/public`
- MySQL: `.env`-এ থাকা Hiba database; পাসওয়ার্ড কখনো গিটে বা চ্যাটে দেবেন না।
- Account-এর `/home/kuvaacskks/public_html` অন্য ডোমেইনের হতে পারে—Hiba deploy সেটি ব্যবহার করবে না।

> প্রথম ইনস্টল সম্পন্ন। পরবর্তী আপডেটে `install.sh` নয়—শুধু `deploy.sh`। `migrate:fresh` কখনো নয়।

---

## একবারের নিরাপদ প্রস্তুতি (নতুন deploy স্ক্রিপ্ট প্রথমবার চালানোর আগে)

### ০. লোকাল ফাইলে v25.9.3 নিরাপত্তা আপডেট বসান

লোকাল প্রজেক্টের ব্যাকআপ আগে সম্পন্ন করুন। প্যাকেজটি প্রজেক্ট ফোল্ডারের বাইরে রাখুন (যেমন `F:\hiba_update_v25.9.3.php`), তারপর Git Bash-এ:

```bash
cd /f/xampp/htdocs/hibaproj
php /f/hiba_update_v25.9.3.php --keep-db
```

এটি `.env` ও লোকাল ডেটাবেজ রেখে deploy/install স্ক্রিপ্ট, MySQL migration fix, `.env.example` এবং এই গাইড আপডেট করবে। প্যাকেজটি প্রজেক্টের ভেতরে রাখবেন না—নইলে push scanner সেটি ব্লক করবে।

### ১. লোকাল প্রজেক্ট পরীক্ষা ও GitHub-এ push

Windows Git Bash-এ XAMPP প্রজেক্ট ফোল্ডারে:

```bash
cd /f/xampp/htdocs/hibaproj
bash bin/check-sync.sh
```

পরীক্ষা ঠিক থাকলে:

```bash
bash bin/push.sh "নিরাপদ cPanel deploy ও MySQL backup"
bash bin/check-sync.sh
```

দ্বিতীয় কমান্ডে `✅ লোকাল = কমিট = GitHub (same to same)` নিশ্চিত করুন। `.env`, MySQL/SQLite ডেটা, `.backups`, uploads, `vendor`—কোনোটিই push হওয়া উচিত নয়।

### ২. সার্ভারে নতুন deploy কোড নামান—পুরোনো deploy চালাবেন না

cPanel Terminal-এ:

```bash
cd /home/kuvaacskks/hiba.aabaz.com
export PATH="$HOME/bin:$PATH"
git status --short
```

`git status --short`-এ tracked ফাইলের পরিবর্তন থাকলে **থামুন** এবং আগে যাচাই করুন। পরিষ্কার থাকলে:

```bash
git pull --ff-only origin main
```

এটি শুধু code/script আপডেট করবে; `.env` ও ডেটাবেজ Git-এর বাইরে থাকবে। এই প্রথমবার **`bash bin/deploy.sh` আগে চালাবেন না**—পুরোনো স্ক্রিপ্টে shared web-root-এর ঝুঁকি ছিল।

### ৩. `.env`-এ Hiba-র নিজস্ব Document Root বসান

```bash
sed -i 's/\r$//' .env
if grep -q '^HIBA_DOCROOT=' .env; then
  sed -i 's#^HIBA_DOCROOT=.*#HIBA_DOCROOT=/home/kuvaacskks/hiba.aabaz.com/public#' .env
else
  echo 'HIBA_DOCROOT=/home/kuvaacskks/hiba.aabaz.com/public' >> .env
fi
grep '^HIBA_DOCROOT=' .env
```

আউটপুটে ঠিক এই পথ থাকা চাই:

```text
HIBA_DOCROOT=/home/kuvaacskks/hiba.aabaz.com/public
```

DB credentials বা `APP_KEY` পরিবর্তন করবেন না। cPanel Domains-এ Document Root-ও এই একই `public` ফোল্ডারই থাকতে হবে।

### ৪. MySQL backup utility আছে কি না দেখুন

```bash
command -v mysqldump || command -v mariadb-dump
```

কোনো path এলে deploy স্ক্রিপ্ট MySQL backup করতে পারবে। কিছু না এলে deploy স্ক্রিপ্ট নিরাপত্তার জন্য **maintenance mode-এ যাওয়ার আগেই থেমে যাবে**। তখন হোস্টিং সাপোর্টকে MySQL dump utility চালু করতে বলুন।

### ৫. একবার deploy চালান

```bash
php artisan config:clear
php artisan optimize
bash bin/deploy.sh
```

স্ক্রিপ্টটি:

1. `.env`-এর সক্রিয় MySQL configuration দিয়ে private `.cnf` বানিয়ে `mysqldump` চালায়; password command line-এ দেখায় না।
2. `.backups/`-এ `.sql.gz` backup রাখে (সর্বশেষ ৫টি); DB dump না হলে deploy শুরু করে না।
3. GitHub-এর `main` থেকে code আনে; `.env`/ডেটাবেজ গিট দিয়ে বদলায় না।
4. `php artisan migrate --force` চালায়—**কখনো `migrate:fresh` নয়**।
5. Hiba-র docroot যদি `public/`-এর সঙ্গে একই হয়, CSS/JS-কে delete/copy করে না; shared `public_html`-এ হাত দেয় না.
6. কাজ শেষে site-কে maintenance mode থেকে বের করে HTTP status পরীক্ষা করে.

---

## এরপরের প্রতিটি আপডেট (লোকাল → GitHub → live)

### A. লোকাল

1. XAMPP-এ কোড পরিবর্তন করুন।
2. প্রয়োজনীয় টেস্ট চালান।
3. `bash bin/check-sync.sh` চালান।
4. `bash bin/push.sh "আপডেটের বর্ণনা"` চালান।
5. আবার `bash bin/check-sync.sh` চালিয়ে GitHub-এ পৌঁছেছে নিশ্চিত করুন।

### B. সার্ভার

```bash
cd /home/kuvaacskks/hiba.aabaz.com
export PATH="$HOME/bin:$PATH"
bash bin/deploy.sh
```

**প্রতি deploy-এর আগে আলাদা `git pull`, `install.sh`, `migrate`, বা `key:generate` চালানোর দরকার নেই।** নতুন deploy script নিজেই backup → fetch/reset → dependency update (দরকার হলে) → migration → cache → HTTP check করবে.

---

## নিরাপত্তা ও rollback

- `.env`-এ MySQL credentials ও APP_KEY থাকে: GitHub-এ দেবেন না; কাউকে screenshot পাঠালে password ঢেকে দিন.
- `APP_KEY` একবার তৈরি হলে বদলাবেন না; বদলালে encrypted data ও session invalid হতে পারে.
- deploy-এ error হলে EXIT trap maintenance mode বন্ধ করার চেষ্টা করে; শেষের error ও `storage/logs/laravel.log` দেখুন.
- MySQL backups: `/home/kuvaacskks/hiba.aabaz.com/.backups/db-*.sql.gz` (web-root-এর বাইরে, mode `600`).
- কোনো schema/data restore দরকার হলে নিজে `migrate:fresh` করবেন না; আগে নির্দিষ্ট backup restore plan নিন.
- cPanel account-এর shared `/home/kuvaacskks/public_html/index.php` Hiba ব্যবহার করে না. Hiba-র domain root `.../hiba.aabaz.com/public`.

## কখন deploy থামাবেন

- `git status --short` tracked পরিবর্তন দেখায়.
- MySQL dump utility অনুপস্থিত / backup ফাইল তৈরি হয়নি.
- `.env`-এর DB connection বা `HIBA_DOCROOT` নিয়ে সন্দেহ.
- migration error: পরের কোনো seeder বা `migrate:fresh` চালাবেন না; error পাঠান।
