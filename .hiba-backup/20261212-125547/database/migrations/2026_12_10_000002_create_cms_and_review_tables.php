<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // অ্যাডমিন-তৈরি পেজ (slug দিয়ে /p/{slug} এ দেখা যাবে)
        Schema::create('cms_pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('title_bn');
            $table->string('title_en')->nullable();
            $table->text('excerpt')->nullable();
            $table->longText('body_bn')->nullable();
            $table->longText('body_en')->nullable();
            $table->string('menu_label')->nullable();
            $table->boolean('show_in_menu')->default(false);
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 500)->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // অ্যাডমিন/মোডারেটরের যাচাই — সংশোধন অনুরোধ, নোট, ইতিহাস
        Schema::create('listing_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('listing_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('action', ['approved', 'rejected', 'changes_requested', 'featured', 'unfeatured', 'edited', 'withdrawn']);
            $table->text('note')->nullable();
            $table->json('changes')->nullable();      // কোন ফিল্ড বদলানো হলো
            $table->timestamps();
            $table->index(['listing_id', 'created_at']);
        });

        // লিস্টিং রিভিউ সংক্রান্ত নতুন কলাম
        Schema::table('listings', function (Blueprint $table) {
            $table->text('review_note')->nullable();
            $table->timestamp('changes_requested_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {
            $table->dropColumn(['review_note', 'changes_requested_at']);
        });
        Schema::dropIfExists('listing_reviews');
        Schema::dropIfExists('cms_pages');
    }
};
