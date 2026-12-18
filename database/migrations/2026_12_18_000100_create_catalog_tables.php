<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('templates', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('name');
            // Blade component folder key: resources/views/components/invitation/{component}
            $table->string('component', 60)->unique();
            $table->string('category', 40)->index();
            $table->string('description')->nullable();
            $table->string('thumbnail')->nullable(); // optional override path on media disk
            $table->json('schema');       // field & section schema used to validate invitation data
            $table->json('sample_data');  // dummy data for catalog previews
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('plans', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('slug', 40)->unique();
            $table->string('name');
            $table->string('tagline')->nullable();
            $table->unsignedInteger('price'); // IDR, no decimals
            $table->unsignedSmallInteger('duration_days');
            // {max_guests, max_photos, music, envelope, premium_templates, remove_branding}
            $table->json('features');
            $table->boolean('is_active')->default(true);
            $table->unsignedInteger('sort')->default(0);
            $table->timestamps();
        });

        Schema::create('vouchers', function (Blueprint $table) {
            $table->ulid('id')->primary();
            $table->string('code', 40)->unique();
            $table->string('type', 10); // percent | fixed
            $table->unsignedInteger('value');
            $table->unsignedInteger('max_discount')->nullable();
            $table->foreignUlid('plan_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedInteger('max_uses')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vouchers');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('templates');
    }
};
