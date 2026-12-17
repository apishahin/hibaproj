<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            SettingsSeeder::class,
            GeoFullSeeder::class,
            CategorySeeder::class,
            HubSeeder::class,
        ]);

        if (! app()->environment('production')) {
            $this->call([
                DemoSeeder::class,
                DemoNotificationSeeder::class,
            ]);
        }
    }
}
