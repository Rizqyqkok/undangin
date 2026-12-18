<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invitations', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('user_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('template_id')->constrained()->restrictOnDelete();
            $table->foreignUlid('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->string('slug', 60)->nullable()->unique();
            $table->string('title');
            $table->json('data');
            $table->json('settings')->nullable(); // e.g. whatsapp message template
            $table->string('status', 20)->default('draft')->index(); // draft | published | taken_down
            $table->timestamp('active_until')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('last_saved_at')->nullable();
            $table->string('takedown_reason')->nullable();
            $table->unsignedInteger('views_count')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('media', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('collection', 30)->index(); // gallery | cover | groom | bride | music | qris
            $table->string('disk', 30);
            $table->string('original_path')->nullable();
            $table->string('path')->nullable();       // optimized WebP / audio
            $table->string('thumb_path')->nullable(); // small WebP
            $table->string('og_path')->nullable();    // 1200x630 JPEG for Open Graph
            $table->string('mime', 80)->nullable();
            $table->unsignedInteger('size')->default(0);
            $table->unsignedSmallInteger('width')->nullable();
            $table->unsignedSmallInteger('height')->nullable();
            $table->string('status', 20)->default('processing'); // processing | ready | failed
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('guests', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('invitation_id')->constrained()->cascadeOnDelete();
            $table->string('token', 32)->unique();
            $table->string('name');
            $table->string('phone', 30)->nullable();
            $table->string('category', 40)->nullable()->index();
            $table->timestamp('opened_at')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();
            $table->index(['invitation_id', 'name']);
        });

        Schema::create('rsvps', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('attendance', 10); // yes | no | maybe
            $table->unsignedTinyInteger('pax')->default(1);
            $table->string('note', 500)->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->unique(['invitation_id', 'guest_id']);
        });

        Schema::create('wishes', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->foreignUlid('invitation_id')->constrained()->cascadeOnDelete();
            $table->foreignUlid('guest_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 80);
            $table->text('message');
            $table->boolean('is_visible')->default(true);
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
            $table->index(['invitation_id', 'is_visible', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wishes');
        Schema::dropIfExists('rsvps');
        Schema::dropIfExists('guests');
        Schema::dropIfExists('media');
        Schema::dropIfExists('invitations');
    }
};
