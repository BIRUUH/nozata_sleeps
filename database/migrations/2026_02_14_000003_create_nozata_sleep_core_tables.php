<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('global_sounds', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('category', 50)->index();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('preview_path')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedBigInteger('file_size_bytes')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->boolean('is_featured')->default(false)->index();
            $table->unsignedBigInteger('play_count')->default(0);
            $table->timestamps();
        });

        Schema::create('user_sound_presets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->boolean('is_default')->default(false)->index();
            $table->timestamps();
        });

        Schema::create('preset_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_sound_preset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('global_sound_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('layer_order')->default(1);
            $table->unsignedTinyInteger('volume')->default(70);
            $table->unsignedSmallInteger('fade_in_seconds')->default(3);
            $table->unsignedSmallInteger('fade_out_seconds')->default(3);
            $table->timestamps();
            $table->unique(['user_sound_preset_id', 'global_sound_id']);
        });

        Schema::create('sleep_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->dateTime('started_at')->index();
            $table->dateTime('ended_at')->nullable()->index();
            $table->unsignedInteger('duration_minutes')->nullable();
            $table->unsignedInteger('target_minutes')->default(480);
            $table->integer('target_delta_minutes')->default(0);
            $table->unsignedTinyInteger('disturbance_count')->default(0);
            $table->string('mood_before', 20)->nullable();
            $table->string('mood_after', 20)->nullable();
            $table->unsignedTinyInteger('subjective_rating')->nullable();
            $table->text('notes')->nullable();
            $table->string('source', 20)->default('manual')->index();
            $table->string('status', 20)->default('active')->index();
            $table->unsignedInteger('sleep_debt_minutes')->default(0);
            $table->foreignId('sound_preset_id')->nullable()->constrained('user_sound_presets')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('sleep_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sleep_session_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('score')->index();
            $table->string('category', 20)->index();
            $table->unsignedTinyInteger('duration_component')->default(0);
            $table->unsignedTinyInteger('consistency_component')->default(0);
            $table->unsignedTinyInteger('disturbance_component')->default(0);
            $table->unsignedTinyInteger('subjective_component')->default(0);
            $table->unsignedTinyInteger('streak_component')->default(0);
            $table->decimal('weekly_comparison_percent', 6, 2)->default(0);
            $table->text('insight')->nullable();
            $table->timestamps();
        });

        Schema::create('user_uploaded_sounds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size_bytes');
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->timestamps();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type', 50)->index();
            $table->string('title');
            $table->text('message');
            $table->dateTime('scheduled_at')->nullable()->index();
            $table->dateTime('sent_at')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('admin_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')->constrained('users')->cascadeOnDelete();
            $table->string('action', 100)->index();
            $table->string('target_type', 100)->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->ipAddress('ip_address')->nullable();
            $table->text('user_agent')->nullable();
            $table->json('payload')->nullable();
            $table->timestamps();
        });

        Schema::create('user_global_sound_favorites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('global_sound_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'global_sound_id']);
        });

        Schema::create('alarms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label');
            $table->time('wake_time');
            $table->time('smart_window_start')->nullable();
            $table->time('smart_window_end')->nullable();
            $table->unsignedTinyInteger('max_snooze')->default(3);
            $table->string('alarm_sound')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->json('days')->nullable();
            $table->timestamps();
        });

        Schema::create('user_badges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('badge_key', 50)->index();
            $table->string('label');
            $table->dateTime('earned_at');
            $table->timestamps();
            $table->unique(['user_id', 'badge_key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
        Schema::dropIfExists('alarms');
        Schema::dropIfExists('user_global_sound_favorites');
        Schema::dropIfExists('admin_logs');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('user_uploaded_sounds');
        Schema::dropIfExists('sleep_scores');
        Schema::dropIfExists('sleep_sessions');
        Schema::dropIfExists('preset_details');

        Schema::dropIfExists('user_sound_presets');
        Schema::dropIfExists('global_sounds');
    }
};
