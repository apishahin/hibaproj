<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * v25.9 — লাইভ সার্ভারে প্রথম সেটআপের এক কমান্ড।
 *   php artisan hiba:setup            → আসল সাইট (শুধু সেটিংস, ভূমিকা, বিভাগ, ক্যাটাগরি, হাব)
 *   php artisan hiba:setup --demo     → সাথে ডেমো ইউজার/উপহার/গল্প (faker দরকার হয় না)
 *   php artisan hiba:setup --demo --force  → ডেটাবেজে ডেটা থাকলেও জোর করে সিড
 *
 * কেন আলাদা কমান্ড: প্রোডাকশনে `composer install --no-dev` চলে, তখন fakerphp/faker
 * থাকে না — ফলে DemoSeeder-এর User::factory() ভেঙে পড়ে। এই কমান্ড তাই
 * faker ছাড়াই চলে এবং প্রথম অ্যাডমিনও নিজেই বানিয়ে দেয়।
 */
class SetupFreshCommand extends Command
{
    protected $signature = 'hiba:setup
        {--demo : ডেমো ডেটা (ইউজার, উপহার, গল্প) সহ}
        {--admin= : প্রথম অ্যাডমিনের ইমেইল}
        {--password= : প্রথম অ্যাডমিনের পাসওয়ার্ড (না দিলে র‍্যান্ডম)}
        {--force : ডেটা থাকলেও জোর করে চালাও}';

    protected $description = 'লাইভ সেটআপ — সেটিংস, ভূমিকা, ভূগোল, ক্যাটাগরি ও (চাইলে) ডেমো ডেটা, faker ছাড়াই';

    public function handle(): int
    {
        $demo = (bool) $this->option('demo');
        $force = (bool) $this->option('force');

        if (! $force) {
            $users = DB::table('users')->count();
            if ($users > 0) {
                $this->components->warn("ডেটাবেজে আগেই {$users} জন ইউজার আছে — কিছু করা হলো না (--force দিলে জোর করা যাবে)");

                return self::SUCCESS;
            }
        }

        // ১) ভিত্তি — faker লাগে না
        $this->components->task('ভূমিকা ও অনুমতি', fn () => Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\RolePermissionSeeder', '--force' => true]));
        $this->components->task('সাইট সেটিংস', fn () => Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\SettingsSeeder', '--force' => true]));
        $this->components->task('বিভাগ ও জেলা', fn () => Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\GeoFullSeeder', '--force' => true]));
        $this->components->task('ক্যাটাগরি', fn () => Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\CategorySeeder', '--force' => true]));
        $this->components->task('সেফ হাব', fn () => Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\HubSeeder', '--force' => true]));

        // ২) ডেমো ডেটা — শুধু চাইলে
        if ($demo) {
            $this->components->task('ডেমো ডেটা (ইউজার, উপহার, গল্প)', function () {
                Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DemoSeeder', '--force' => true]);
                Artisan::call('db:seed', ['--class' => 'Database\\Seeders\\DemoNotificationSeeder', '--force' => true]);
            });
        }

        // ৩) প্রথম অ্যাডমিন
        $admin = $this->makeAdmin();

        $this->newLine();
        $this->components->info('সেটআপ শেষ!');
        $this->table(['কী', 'মান'], [
            ['ইউজার', (string) DB::table('users')->count()],
            ['উপহার', (string) DB::table('listings')->count()],
            ['অ্যাডমিন', $admin['email']],
            ['পাসওয়ার্ড', $admin['password'] ?? '(আগেই ছিল — বদলানো হয়নি)'],
        ]);

        if ($admin['password']) {
            $this->components->warn('এই পাসওয়ার্ডটা এখনই লিখে রাখুন — আর দেখানো হবে না।');
        }

        return self::SUCCESS;
    }

    /** প্রথম অ্যাডমিন — না থাকলে বানাই, থাকলে ছুঁই না */
    private function makeAdmin(): array
    {
        $userModel = \App\Models\User::class;
        $existing = $userModel::query()->whereHas('roles', fn ($q) => $q->where('name', 'super-admin'))->first()
            ?? $userModel::query()->orderBy('id')->first();

        if ($existing) {
            if (! $existing->hasRole('super-admin')) {
                $existing->assignRole('super-admin');
            }

            return ['email' => $existing->email ?: $existing->phone, 'password' => null];
        }

        $email = $this->option('admin') ?: 'admin@'.(parse_url((string) setting('site.url', config('app.url')), PHP_URL_HOST) ?: 'localhost');
        $password = $this->option('password') ?: Str::password(12, symbols: false);

        $user = $userModel::create([
            'name' => 'অ্যাডমিন',
            'email' => $email,
            'password' => bcrypt($password),
            'locale' => 'bn',
            'status' => 'active',
            'is_verified' => true,
            'onboarding_completed' => true,
        ]);
        $user->assignRole('super-admin');

        return ['email' => $email, 'password' => $password];
    }
}
