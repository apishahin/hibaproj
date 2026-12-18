<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // উপহার (gift listings)
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('condition', ['new', 'like_new', 'good', 'functional'])->default('good');
            $table->enum('handover_mode', ['safe_hub', 'public_landmark', 'courier'])->default('safe_hub');
            $table->json('photos')->nullable();
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->nullOnDelete();
            $table->foreignId('union_id')->nullable()->constrained('unions')->nullOnDelete();
            $table->foreignId('preferred_hub_id')->nullable()->constrained('safe_hubs')->nullOnDelete();
            $table->string('address_note')->nullable();
            $table->enum('status', ['pending', 'approved', 'changes_requested', 'reserved', 'handed_over', 'rejected', 'withdrawn'])
                ->default('pending');
            $table->text('rejection_reason')->nullable();
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status', 'district_id', 'category_id']);
            $table->index(['status', 'approved_at']);
        });

        // মর্যাদাপূর্ণ চাওয়া (wishes)
        Schema::create('wishes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('requester_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->string('title');
            $table->text('story');
            $table->enum('urgency', ['normal', 'urgent', 'medical'])->default('normal');
            $table->boolean('is_anonymous')->default(true);
            $table->foreignId('division_id')->nullable()->constrained('divisions')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained('districts')->nullOnDelete();
            $table->foreignId('upazila_id')->nullable()->constrained('upazilas')->nullOnDelete();
            // Keep wish workflow states extensible across database drivers (pending/rejected moderation states).
            $table->string('status')->default('open');
            $table->timestamps();
            $table->index(['status', 'urgency']);
        });

        // হস্তান্তর (handovers) — স্ট্যাটাস ও PIN নিরাপদ
        Schema::create('handovers', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code', 16)->unique();
            $table->foreignId('listing_id')->nullable()->constrained('listings')->nullOnDelete();
            $table->foreignId('wish_id')->nullable()->constrained('wishes')->nullOnDelete();
            $table->foreignId('donor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('recipient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('safe_hub_id')->nullable()->constrained('safe_hubs')->nullOnDelete();
            $table->foreignId('mediator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by_mediator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('pin_hash');
            $table->text('pin_plain')->nullable(); // গ্রহীতার দেখার জন্য এনক্রিপ্টেড
            $table->unsignedTinyInteger('pin_attempts')->default(0);
            $table->timestamp('pin_expires_at')->nullable();
            $table->timestamp('scheduled_at')->nullable();
            $table->string('allocated_table')->nullable();
            $table->text('coordination_note')->nullable();
            $table->enum('status', ['pending_acceptance', 'scheduled', 'at_hub', 'completed', 'cancelled', 'no_show'])
                ->default('pending_acceptance');
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->index(['status', 'scheduled_at']);
            $table->index(['donor_id', 'status']);
            $table->index(['recipient_id', 'status']);
        });

        Schema::create('handover_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('handover_id')->constrained('handovers')->cascadeOnDelete();
            $table->foreignId('sender_id')->constrained('users')->cascadeOnDelete();
            $table->text('body');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->index(['handover_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('handover_messages');
        Schema::dropIfExists('handovers');
        Schema::dropIfExists('wishes');
        Schema::dropIfExists('listings');
    }
};
