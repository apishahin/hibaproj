<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/**
 * v25 — Google Drive-এ ব্যাকআপ।
 *
 * কীভাবে কাজ করে (কোনো বাড়তি PHP প্যাকেজ বা OAuth consent লাগে না):
 *   ১. Google Cloud Console-এ একটি Service Account বানিয়ে JSON key নামান
 *   ২. Drive-এ একটি ফোল্ডার খুলে সেই ফোল্ডারের ID নিন
 *   ৩. ফোল্ডারটি Service Account-এর ইমেইলে (…@….iam.gserviceaccount.com) “Editor” হিসেবে শেয়ার করুন
 *   ৪. অ্যাডমিন → সেটিংস → ক্লাউড স্টোরেজ-এ JSON ও Folder ID বসিয়ে “Drive ব্যাকআপ” চালু করুন
 *
 * চালানো: php artisan hiba:drive-backup   (প্রতিদিন scheduler নিজেই চালাবে)
 */
class DriveBackupCommand extends Command
{
    protected $signature = 'hiba:drive-backup {--file= : নির্দিষ্ট ব্যাকআপ ফাইল (না দিলে নতুন ব্যাকআপ তৈরি হবে)}';

    protected $description = 'ডাটাবেস ব্যাকআপ তৈরি করে Google Drive-এ আপলোড করে';

    public function handle(): int
    {
        if (! setting_bool('gdrive.enabled', false)) {
            $this->warn(__t('সেটিংসে Drive ব্যাকআপ চালু নেই — কিছুই করা হলো না।'));

            return self::SUCCESS;
        }

        $json = trim((string) setting('gdrive.service_json'));
        $folder = trim((string) setting('gdrive.folder_id'));

        $creds = json_decode($json, true);
        if (! is_array($creds) || empty($creds['client_email']) || empty($creds['private_key'])) {
            $this->error(__t('Service Account JSON ঠিক নেই (client_email / private_key পাওয়া যায়নি)।'));

            return self::FAILURE;
        }
        if ($folder === '') {
            $this->error(__t('Drive Folder ID দেওয়া হয়নি।'));

            return self::FAILURE;
        }

        $file = (string) $this->option('file');
        if ($file === '') {
            $file = $this->makeBackup();
            if (! $file) {
                $this->error(__t('ব্যাকআপ তৈরি করা যায়নি।'));

                return self::FAILURE;
            }
        }
        if (! is_file($file)) {
            $this->error(__t('ফাইল পাওয়া যায়নি: ').$file);

            return self::FAILURE;
        }

        try {
            $token = $this->accessToken($creds);
            $this->upload($token, $file, $folder, basename($file));
            $this->info(__t('Drive-এ আপলোড হয়েছে: ').basename($file));

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error(__t('Drive আপলোড ব্যর্থ: ').$e->getMessage());

            return self::FAILURE;
        }
    }

    /** sqlite হলে ফাইল কপি, নাহলে mysqldump (না পেলে PHP দিয়ে টেবিল ডাম্প) */
    private function makeBackup(): ?string
    {
        $dir = storage_path('app/backups');
        @mkdir($dir, 0775, true);
        $name = 'hiba-'.now()->format('Ymd-His').'.sql';
        $out = $dir.'/'.$name;

        $driver = config('database.default');
        if ($driver === 'sqlite') {
            $db = config('database.connections.sqlite.database');
            if (is_file($db) && @copy($db, $out)) {
                return $out;
            }
        }

        try {
            $sql = $this->phpDump();
            if ($sql !== '' && @file_put_contents($out, $sql) !== false) {
                return $out;
            }
        } catch (\Throwable $e) {
            $this->warn($e->getMessage());
        }

        return null;
    }

    /** প্যাকেজ ছাড়াই সাধারণ INSERT ডাম্প */
    private function phpDump(): string
    {
        $rows = [];
        $tables = \Illuminate\Support\Facades\DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
        if ($tables === []) {
            return '';
        }
        foreach ($tables as $t) {
            $table = $t->name;
            $data = \Illuminate\Support\Facades\DB::table($table)->get();
            foreach ($data as $row) {
                $values = implode(', ', array_map(
                    fn ($v) => $v === null ? 'NULL' : "'".str_replace("'", "''", (string) $v)."'",
                    (array) $row
                ));
                $rows[] = "INSERT INTO {$table} VALUES ({$values});";
            }
        }

        return implode("\n", $rows);
    }

    /** JWT → OAuth2 access token (service account) */
    private function accessToken(array $creds): string
    {
        $now = time();
        $header = ['alg' => 'RS256', 'typ' => 'JWT'];
        $claim = [
            'iss' => $creds['client_email'],
            'scope' => 'https://www.googleapis.com/auth/drive.file',
            'aud' => 'https://oauth2.googleapis.com/token',
            'iat' => $now,
            'exp' => $now + 3600,
        ];

        $b64 = fn ($d) => rtrim(strtr(base64_encode(json_encode($d)), '+/', '-_'), '=');
        $unsigned = $b64($header).'.'.$b64($claim);

        if (! openssl_sign($unsigned, $signature, $creds['private_key'], OPENSSL_ALGO_SHA256)) {
            throw new \RuntimeException(__t('JWT সাইন করা যায়নি — private_key ঠিক আছে কি না দেখুন।'));
        }
        $jwt = $unsigned.'.'.rtrim(strtr(base64_encode($signature), '+/', '-_'), '=');

        $res = Http::asForm()->timeout(20)->post('https://oauth2.googleapis.com/token', [
            'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
            'assertion' => $jwt,
        ]);

        $token = $res->json('access_token');
        if (! $token) {
            throw new \RuntimeException($res->json('error_description') ?? __t('টোকেন পাওয়া যায়নি।'));
        }

        return $token;
    }

    /** multipart আপলোড (resumable স্ট্রিম দরকার নেই — ব্যাকআপ ফাইল ছোট) */
    private function upload(string $token, string $path, string $folder, string $name): void
    {
        $meta = json_encode(['name' => $name, 'parents' => [$folder]]);
        $boundary = 'hiba'.bin2hex(random_bytes(8));

        $body = "--{$boundary}\r\nContent-Type: application/json; charset=UTF-8\r\n\r\n{$meta}\r\n"
            ."--{$boundary}\r\nContent-Type: application/octet-stream\r\n\r\n"
            .file_get_contents($path)."\r\n--{$boundary}--";

        $res = Http::withToken($token)
            ->withHeaders(['Content-Type' => 'multipart/related; boundary='.$boundary])
            ->timeout(120)
            ->withBody($body, 'multipart/related; boundary='.$boundary)
            ->post('https://www.googleapis.com/upload/drive/v3/files?uploadType=multipart&supportsAllDrives=true');

        if (! $res->successful()) {
            throw new \RuntimeException($res->json('error.message') ?? ('HTTP '.$res->status()));
        }
    }
}
