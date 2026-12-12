<?php

namespace App\Console\Commands;

use Illuminate\Foundation\Console\StorageLinkCommand as BaseStorageLinkCommand;

/**
 * `php artisan storage:link` — লিংক আগে থেকেই থাকলে লাল ERROR-এর বদলে
 * বন্ধুত্বপূর্ণ বার্তা দেখায় (Windows-এ এটি খুব সাধারণ ব্যাপার)।
 */
class StorageLinkCommand extends BaseStorageLinkCommand
{
    public function handle()
    {
        foreach ($this->links() as $link => $target) {
            if (file_exists($link)) {
                $this->components->info("লিংক আগে থেকেই আছে — কিছু করার দরকার নেই: [{$link}]");

                continue;
            }

            $this->laravel->make('files')->link($target, $link);
            $this->components->info("লিংক তৈরি হয়েছে: [{$link}] → [{$target}]");
        }
    }
}
