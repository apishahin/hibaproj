<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

/**
 * v16 — ব্যাকআপ, রিস্টোর ও ক্যাশে পরিষ্কার।
 * ব্যাকআপ = ডাটাবেস (SQLite ফাইল বা MySQL ডাম্প) + storage/app/public এর ছবি।
 * সব ব্যাকআপ storage/app/backups-এ রাখা হয়, অ্যাডমিন প্যানেল থেকে ডাউনলোড/রিস্টোর করা যায়।
 */
class MaintenanceController extends Controller
{
    private function dir(): string
    {
        $path = storage_path('app/backups');
        File::ensureDirectoryExists($path);

        return $path;
    }

    public function index()
    {
        $files = collect(File::files($this->dir()))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.zip'))
            ->map(fn ($f) => [
                'name' => $f->getFilename(),
                'size' => $f->getSize(),
                'at' => $f->getMTime(),
            ])
            ->sortByDesc('at')->values();

        return view('admin.maintenance', [
            'title' => __t('ব্যাকআপ ও ক্যাশে — হীবা'),
            'activeNav' => 'admin.settings',
            'backups' => $files,
            'dbDriver' => DB::connection()->getDriverName(),
            'cacheDriver' => config('cache.default'),
            'sessionDriver' => config('session.driver'),
            'queueDriver' => config('queue.default'),
            'storageDisk' => config('filesystems.default'),
            'keep' => (int) setting('backup.keep', 5),
            'phpVersion' => PHP_VERSION,
            'laravelVersion' => app()->version(),
        ]);
    }

    /**
     * v19 — টেস্ট মেইল: SMTP সেটিংস ঠিক আছে কি না এক ক্লিকে যাচাই।
     * যে ইমেইলে পাঠাবেন সেটি না দিলে অ্যাডমিনের নিজের ইমেইলে যাবে।
     */
    public function testMail(Request $request)
    {
        $data = $request->validate([
            'to' => ['nullable', 'email', 'max:190'],
        ], [], ['to' => __t('ইমেইল')]);

        $to = $data['to'] ?: $request->user()->email;

        if (blank($to)) {
            return back()->with('error', __t('কোনো ঠিকানা পাওয়া যায়নি — একটি ইমেইল লিখে দিন।'));
        }

        try {
            \Illuminate\Support\Facades\Mail::raw(
                __t('এটি হীবা থেকে পাঠানো একটি পরীক্ষামূলক মেইল। SMTP ঠিকঠাক কাজ করছে।'),
                function ($message) use ($to) {
                    $message->to($to)->subject(setting('site.name', __t('হীবা')).__t(' — টেস্ট মেইল'));
                }
            );

            AuditLog::record('mail.tested', $request->user()->id, null, null, ['to' => $to]);

            return back()->with('status', __t('টেস্ট মেইল পাঠানো হয়েছে — ').$to.__t(' এর ইনবক্স (স্প্যাম ফোল্ডারও) দেখুন।'));
        } catch (\Throwable $e) {
            return back()->with('error', __t('মেইল পাঠানো যায়নি: ').mb_substr($e->getMessage(), 0, 240));
        }
    }

    /** v19 — টেস্ট SMS: প্রোভাইডার ও API key ঠিক আছে কি না যাচাই */
    public function testSms(Request $request)
    {
        $data = $request->validate([
            'phone' => ['nullable', 'string', 'max:20'],
        ], [], ['phone' => __t('মোবাইল নম্বর')]);

        $phone = preg_replace('/[^0-9+]/', '', (string) ($data['phone'] ?: $request->user()->phone));

        if (blank($phone) || strlen(preg_replace('/\D/', '', $phone)) < 11) {
            return back()->with('error', __t('সঠিক মোবাইল নম্বর দিন (যেমন 01XXXXXXXXX)।'));
        }

        $sender = app(\App\Services\Sms\SmsSender::class);

        if (! $sender->enabled()) {
            return back()->with('error', __t('SMS পাঠানো যাচ্ছে না — OTP ও SMS সেটিংসে “ডেমো মোড” বন্ধ করুন এবং API key দিন।'));
        }

        $ok = $sender->send($phone, setting('site.name', __t('হীবা')).__t(': টেস্ট SMS — সিস্টেম ঠিকঠাক কাজ করছে।'));

        AuditLog::record('sms.tested', $request->user()->id, null, null, ['to' => $phone, 'ok' => $ok]);

        return $ok
            ? back()->with('status', __t('টেস্ট SMS পাঠানো হয়েছে — ').$phone.__t(' নম্বরে দেখুন।'))
            : back()->with('error', __t('SMS পাঠানো যায়নি — প্রোভাইডার, Sender ID ও API key আবার দেখুন (লগে বিস্তারিত আছে)।'));
    }

    /** নতুন ব্যাকআপ তৈরি */
    public function create(Request $request)
    {
        $name = 'hiba-backup-' . now()->format('Ymd-His') . '.zip';
        $zipPath = $this->dir() . DIRECTORY_SEPARATOR . $name;

        $zip = new \ZipArchive();
        if ($zip->open($zipPath, \ZipArchive::CREATE | \ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', __t('ব্যাকআপ ফাইল তৈরি করা যায়নি — storage/app/backups লেখার অনুমতি আছে কি না দেখুন।'));
        }

        // ১) ডাটাবেস
        if (DB::connection()->getDriverName() === 'sqlite') {
            $dbFile = DB::connection()->getDatabaseName();
            if (is_file($dbFile)) {
                $zip->addFile($dbFile, 'database.sqlite');
            }
        } else {
            $zip->addFromString('database.sql', $this->mysqlDump());
        }

        // ২) ডাটাবেসের সাথে না থাকা কনফিগ (তথ্য না রাখা — শুধু রেফারেন্স)
        $zip->addFromString('README.txt', implode("\n", [
            'Hiba backup — ' . now()->toDateTimeString(),
            'Driver: ' . DB::connection()->getDriverName(),
            'Files: database.sql(ite) + storage/ (uploaded images)',
            __t('Restore: Admin → ব্যাকআপ ও ক্যাশে → এই ফাইল আপলোড করে রিস্টোর করুন।'),
        ]));

        // ৩) আপলোড করা ছবি (storage/app/public)
        $publicStorage = storage_path('app/public');
        if (is_dir($publicStorage)) {
            $count = 0;
            foreach (File::allFiles($publicStorage) as $file) {
                if ($count >= 4000) {
                    break;
                }
                $zip->addFile($file->getPathname(), 'storage/' . str_replace('\\', '/', $file->getRelativePathname()));
                $count++;
            }
        }

        $zip->close();

        // পুরোনো ব্যাকআপ মুছে ফেলি (keep সেটিং অনুযায়ী)
        $keep = max(1, (int) setting('backup.keep', 5));
        collect(File::files($this->dir()))
            ->filter(fn ($f) => str_ends_with($f->getFilename(), '.zip'))
            ->sortByDesc(fn ($f) => $f->getMTime())
            ->slice($keep)
            ->each(fn ($f) => File::delete($f->getPathname()));

        AuditLog::record('backup.created', $request->user()->id, null, null, ['file' => $name]);

        return back()->with('status', __t('ব্যাকআপ তৈরি হয়েছে: ') . $name . __t(' — ডাউনলোড করে নিরাপদ জায়গায় রাখুন।'));
    }

    public function download(string $name): BinaryFileResponse
    {
        $path = $this->dir() . DIRECTORY_SEPARATOR . basename($name);
        abort_unless(is_file($path) && str_ends_with($path, '.zip'), 404);

        return response()->download($path);
    }

    public function destroy(Request $request, string $name)
    {
        $path = $this->dir() . DIRECTORY_SEPARATOR . basename($name);
        if (is_file($path)) {
            File::delete($path);
            AuditLog::record('backup.deleted', $request->user()->id, null, null, ['file' => $name]);
        }

        return back()->with('status', __t('ব্যাকআপ মুছে ফেলা হয়েছে।'));
    }

    /** আপলোড করা ব্যাকআপ থেকে রিস্টোর */
    public function restore(Request $request)
    {
        $request->validate([
            'backup' => ['nullable', 'file', 'mimes:zip', 'max:512000'],
            'name' => ['nullable', 'string'],
            'confirm' => ['accepted'],
        ], [], ['confirm' => __t('নিশ্চিতকরণ')]);

        $path = null;
        if ($request->hasFile('backup')) {
            $path = $request->file('backup')->getRealPath();
        } elseif ($name = $request->input('name')) {
            $candidate = $this->dir() . DIRECTORY_SEPARATOR . basename($name);
            $path = is_file($candidate) ? $candidate : null;
        }

        if (! $path) {
            return back()->with('error', __t('ব্যাকআপ ফাইল পাওয়া যায়নি — একটি .zip আপলোড করুন বা তালিকা থেকে বেছে নিন।'));
        }

        // রিস্টোরের আগে বর্তমান অবস্থার নিরাপত্তা-ব্যাকআপ
        $safety = 'pre-restore-' . now()->format('Ymd-His') . '.zip';
        File::copy($path, $this->dir() . DIRECTORY_SEPARATOR . $safety);

        $zip = new \ZipArchive();
        if ($zip->open($path) !== true) {
            return back()->with('error', __t('ফাইলটি পড়া যায়নি — বৈধ .zip ব্যাকআপ দিন।'));
        }

        $tmp = storage_path('app/restore-tmp');
        File::ensureDirectoryExists($tmp);
        File::cleanDirectory($tmp);
        $zip->extractTo($tmp);
        $zip->close();

        $log = [];

        // ১) ডাটাবেস
        $sqlite = $tmp . '/database.sqlite';
        $sql = $tmp . '/database.sql';
        if (is_file($sqlite) && DB::connection()->getDriverName() === 'sqlite') {
            File::copy($sqlite, DB::connection()->getDatabaseName());
            $log[] = __t('SQLite ডাটাবেস রিস্টোর হয়েছে');
        } elseif (is_file($sql) && DB::connection()->getDriverName() !== 'sqlite') {
            DB::unprepared(File::get($sql));
            $log[] = __t('MySQL ডাটাবেস রিস্টোর হয়েছে');
        } else {
            $log[] = __t('ডাটাবেস ফাইল পাওয়া যায়নি — শুধু ছবি রিস্টোর হবে');
        }

        // ২) ছবি
        if (is_dir($tmp . '/storage')) {
            $target = storage_path('app/public');
            File::ensureDirectoryExists($target);
            File::copyDirectory($tmp . '/storage', $target);
            $log[] = __t('আপলোড করা ছবি রিস্টোর হয়েছে');
        }

        File::deleteDirectory($tmp);
        $this->clear();

        AuditLog::record('backup.restored', $request->user()->id, null, null, ['file' => basename($path)]);

        return back()->with('status', __t('রিস্টোর সম্পন্ন — ') . implode(', ', $log) . '।');
    }

    /**
     * v18 — স্টোরেজ রিপোর্ট: কোন ফোল্ডারে কত জায়গা, কতগুলো ছবি বড়।
     * এক ক্লিকে পুরোনো বড় ছবিগুলোও ছোট করা যায় (কোয়ালিটি ঠিক রেখে)।
     */
    public function storage(Request $request)
    {
        $base = storage_path('app/public');
        $groups = [];
        $total = 0;
        $bigCount = 0;
        $limitKb = 300;

        foreach (is_dir($base) ? scandir($base) : [] as $dir) {
            if ($dir === '.' || $dir === '..' || ! is_dir($base . '/' . $dir)) {
                continue;
            }
            $size = 0;
            $count = 0;
            $big = 0;
            foreach (File::allFiles($base . '/' . $dir) as $file) {
                $size += $file->getSize();
                $count++;
                if ($file->getSize() > $limitKb * 1024) {
                    $big++;
                }
            }
            $groups[] = ['name' => $dir, 'size' => $size, 'count' => $count, 'big' => $big];
            $total += $size;
            $bigCount += $big;
        }

        usort($groups, fn ($a, $b) => $b['size'] <=> $a['size']);

        return view('admin.storage', [
            'title' => __t('স্টোরেজ — হীবা'),
            'activeNav' => 'admin.settings',
            'groups' => $groups,
            'total' => $total,
            'bigCount' => $bigCount,
            'limitKb' => $limitKb,
            'maxSide' => (int) setting('media.max_side', 1600),
            'quality' => (int) setting('media.quality', 82),
            'driver' => DB::connection()->getDriverName(),
            'backupCount' => count(glob(storage_path('app/backups/*.zip')) ?: []),
        ]);
    }

    /** v18 — সব বড় ছবি একবারে ছোট করে দিই */
    public function recompress(Request $request)
    {
        $base = storage_path('app/public');
        $optimizer = app(\App\Services\Media\ImageOptimizer::class);
        $saved = 0;
        $done = 0;
        $limitKb = (int) $request->input('limit_kb', 300);

        foreach (['listings', 'wishes', 'cms', 'settings', 'branding', 'avatars'] as $dir) {
            if (! is_dir($base . '/' . $dir)) {
                continue;
            }
            foreach (File::allFiles($base . '/' . $dir) as $file) {
                if ($file->getSize() < $limitKb * 1024) {
                    continue;
                }
                if (! preg_match('/\.(jpe?g|png|webp)$/i', $file->getFilename())) {
                    continue;
                }
                $saved += $optimizer->optimizeExisting($dir . '/' . $file->getFilename());
                $done++;
            }
        }

        AuditLog::record('storage.recompressed', $request->user()->id, null, null, ['files' => $done, 'saved' => $saved]);

        return back()->with('status', $done . __t('টি ছবি ছোট করা হয়েছে — ') . self::humanSize($saved) . __t(' জায়গা বাঁচল।'));
    }

    /** ক্যাশে ও কম্পাইল করা ভিউ/config পরিষ্কার */
    public function clearCache(Request $request)
    {
        $what = $request->input('what', 'all');
        $done = [];

        $map = [
            'cache' => 'cache:clear',
            'config' => 'config:clear',
            'route' => 'route:clear',
            'view' => 'view:clear',
            'event' => 'event:clear',
            'optimize' => 'optimize:clear',
        ];

        foreach ($map as $key => $command) {
            if ($what !== 'all' && $what !== $key) {
                continue;
            }
            try {
                Artisan::call($command);
                $done[] = $key;
            } catch (\Throwable $e) {
                // কমান্ড থাকলে চালাবে, না থাকলে চুপচাপ এড়িয়ে যাবে
            }
        }

        // অ্যাডমিন-নির্ধারিত ক্যাশও মুছি
        try {
            \Illuminate\Support\Facades\Cache::forget('cms.menu');
            \Illuminate\Support\Facades\Cache::forget('geo.upazila.points');
        } catch (\Throwable $e) {
        }

        AuditLog::record('cache.cleared', $request->user()->id, null, null, ['what' => $what]);

        return back()->with('status', __t('ক্যাশে পরিষ্কার হয়েছে: ') . (implode(', ', $done) ?: __t('কিছুই লাগেনি')) . '।');
    }

    /** MySQL ডাম্প — mysqldump না থাকলে PHP দিয়েই SQL তৈরি করি */
    private function mysqlDump(): string
    {
        // mysqldump থাকলে সেটাই ব্যবহার করি (দ্রুত ও নির্ভরযোগ্য)
        $bin = trim((string) shell_exec('command -v mysqldump 2>/dev/null') ?: '');
        if ($bin !== '') {
            $cfg = config('database.connections.mysql');
            $cmd = sprintf(
                '%s -h%s -P%s -u%s %s %s 2>/dev/null',
                escapeshellcmd($bin),
                escapeshellarg((string) $cfg['host']),
                escapeshellarg((string) $cfg['port']),
                escapeshellarg((string) $cfg['username']),
                empty($cfg['password']) ? '' : '-p' . escapeshellarg((string) $cfg['password']),
                escapeshellarg((string) $cfg['database'])
            );
            $out = (string) shell_exec($cmd);
            if (strlen($out) > 100) {
                return $out;
            }
        }

        // ফলব্যাক: PHP দিয়ে টেবিল-বাই-টেবিল SQL
        $sql = "-- Hiba backup " . now()->toDateTimeString() . "\nSET FOREIGN_KEY_CHECKS=0;\n";
        foreach (DB::select('SHOW TABLES') as $row) {
            $table = array_values((array) $row)[0];
            $create = DB::select("SHOW CREATE TABLE `{$table}`");
            $sql .= "\nDROP TABLE IF EXISTS `{$table}`;\n" . array_values((array) $create[0])[1] . ";\n";
            foreach (DB::table($table)->get() as $record) {
                $values = array_map(fn ($v) => $v === null ? 'NULL' : DB::getPdo()->quote((string) $v), (array) $record);
                $sql .= "INSERT INTO `{$table}` VALUES (" . implode(',', $values) . ");\n";
            }
        }
        $sql .= "\nSET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }

    /** ফাইল আকার পাঠযোগ্য রূপে */
    public static function humanSize(int $bytes): string
    {
        foreach (['B', 'KB', 'MB', 'GB'] as $unit) {
            if ($bytes < 1024) {
                return round($bytes, 1) . ' ' . $unit;
            }
            $bytes /= 1024;
        }

        return round($bytes, 1) . ' TB';
    }
}
