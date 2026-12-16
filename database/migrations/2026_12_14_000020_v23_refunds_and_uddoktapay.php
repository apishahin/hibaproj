<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * v23 — (১) অনুদান ফেরতের পূর্ণ ব্যবস্থা, (২) নতুন পেমেন্ট মাধ্যম UddoktaPay।
 *
 * গেটওয়ে কলামটি enum ছিল — MySQL-এ নতুন মান বসাতে হলে কলামের সংজ্ঞা বদলাতে হয়।
 * SQLite-এ enum মানে check constraint, তাই সেটিও একইভাবে নতুন করে বসানো হয়।
 */
return new class extends Migration
{
    public function up(): void
    {
        /* ---------- ১. UddoktaPay যোগ: gateway কলাম ---------- */
        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY gateway ENUM('bkash', 'sslcommerz', 'uddoktapay', 'manual') NOT NULL");
        } else {
            // SQLite: টেবিলটি নতুন সংজ্ঞায় তৈরি করে ডেটা সরিয়ে নিই
            $this->rebuildSqliteDonations();
        }

        /* ---------- ২. রিফান্ডের তথ্য donation সারিতে ---------- */
        Schema::table('donations', function (Blueprint $table) {
            if (! Schema::hasColumn('donations', 'refund_amount')) {
                $table->decimal('refund_amount', 12, 2)->nullable()->after('amount');
            }
            if (! Schema::hasColumn('donations', 'refunded_at')) {
                $table->timestamp('refunded_at')->nullable()->after('verified_at');
            }
        });

        /* ---------- ৩. রিফান্ডের ইতিহাস (একাধিক আংশিক রিফান্ডও চলবে) ---------- */
        if (! Schema::hasTable('donation_refunds')) {
            Schema::create('donation_refunds', function (Blueprint $table) {
                $table->id();
                $table->foreignId('donation_id')->constrained()->cascadeOnDelete();
                $table->decimal('amount', 12, 2);
                $table->string('method', 20);              // gateway | manual
                $table->string('channel', 30)->nullable(); // uddoktapay | bkash | sslcommerz | bkash_manual ...
                $table->string('status', 20)->default('pending'); // pending | completed | failed
                $table->string('gateway_ref')->nullable(); // গেটওয়ের রিফান্ড রেফারেন্স
                $table->string('reference_no')->nullable(); // ম্যানুয়াল রিফান্ডের রেফারেন্স (বিকাশ ট্রানজেকশন ইত্যাদি)
                $table->text('reason')->nullable();
                $table->text('failure_reason')->nullable();
                $table->foreignId('initiated_by')->nullable()->constrained('users')->nullOnDelete();
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('processed_at')->nullable();
                $table->json('payload')->nullable();
                $table->timestamps();

                $table->index(['donation_id', 'status']);
            });
        }

        /* ---------- ৪. নতুন সেটিংসের ডিফল্ট ---------- */
        // সেটিংস টেবিলটি platform_settings নামে থাকে; টেবিল না থাকলে (খালি ইনস্টল) কিছুই করি না —
        // কারণ Settings::DEFAULTS-এ মানগুলো আগেই দেওয়া আছে
        if (! Schema::hasTable('platform_settings') || ! Schema::hasColumn('platform_settings', 'key')) {
            return;
        }

        foreach ([
            'payment.uddoktapay_enabled' => '0',
            'payment.uddoktapay_mode' => 'sandbox',
            'payment.uddoktapay_base_url' => 'https://sandbox.uddoktapay.com',
            'payment.uddoktapay_api_key' => '',
            'payment.refund_enabled' => '1',
            'payment.refund_requires_approval' => '1',
            'payment.refund_window_days' => '30',
            'payment.refund_gateway' => 'auto',
        ] as $key => $value) {
            if (DB::table('platform_settings')->where('key', $key)->doesntExist()) {
                DB::table('platform_settings')->insert([
                    'key' => $key,
                    'value' => json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    'group' => 'payment',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('donation_refunds');

        Schema::table('donations', function (Blueprint $table) {
            foreach (['refund_amount', 'refunded_at'] as $col) {
                if (Schema::hasColumn('donations', $col)) {
                    $table->dropColumn($col);
                }
            }
        });

        if (Schema::getConnection()->getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE donations MODIFY gateway ENUM('bkash', 'sslcommerz', 'manual') NOT NULL");
        }
    }

    /**
     * SQLite-এ check constraint বদলানোর একমাত্র উপায় — নতুন টেবিল, ডেটা কপি, নাম বদল।
     * বিদেশি কী/ইনডেক্স অক্ষত রাখা হয়।
     */
    private function rebuildSqliteDonations(): void
    {
        $sql = DB::table('sqlite_master')->where('name', 'donations')->value('sql') ?? '';

        // ইতিমধ্যেই uddoktapay থাকলে কিছু করার নেই
        if (str_contains($sql, 'uddoktapay')) {
            return;
        }

        DB::statement('PRAGMA foreign_keys = OFF');
        DB::statement('ALTER TABLE donations RENAME TO donations_v22_backup');

        DB::statement(<<<'SQL'
            CREATE TABLE "donations" (
                "id" integer primary key autoincrement not null,
                "user_id" integer,
                "campaign_id" integer,
                "gateway" varchar check ("gateway" in ('bkash', 'sslcommerz', 'uddoktapay', 'manual')) not null,
                "transaction_id" varchar not null,
                "gateway_trx_id" varchar,
                "amount" numeric not null,
                "currency" varchar not null default 'BDT',
                "status" varchar check ("status" in ('pending', 'completed', 'failed', 'refunded')) not null default 'pending',
                "is_anonymous" tinyint(1) not null default '0',
                "published_to_public_ledger" tinyint(1) not null default '0',
                "payload" text,
                "verified_at" datetime,
                "created_at" datetime,
                "updated_at" datetime,
                "reference" varchar,
                "payment_url" varchar,
                "failure_reason" varchar,
                foreign key("user_id") references "users"("id") on delete set null,
                foreign key("campaign_id") references "campaigns"("id") on delete set null
            )
        SQL);

        $cols = 'id, user_id, campaign_id, gateway, transaction_id, gateway_trx_id, amount, currency, status, is_anonymous, published_to_public_ledger, payload, verified_at, created_at, updated_at, reference, payment_url, failure_reason';

        DB::statement("INSERT INTO donations ({$cols}) SELECT {$cols} FROM donations_v22_backup");
        DB::statement('DROP TABLE donations_v22_backup');
        DB::statement('CREATE UNIQUE INDEX IF NOT EXISTS donations_transaction_id_unique ON donations (transaction_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS donations_gateway_trx_id_index ON donations (gateway_trx_id)');
        DB::statement('CREATE INDEX IF NOT EXISTS donations_status_index ON donations (status)');
        DB::statement('PRAGMA foreign_keys = ON');
    }
};
