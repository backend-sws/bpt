<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ad_clicks', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->index();
            $table->string('ip_subnet', 45)->nullable()->index();
            $table->string('ad_platform', 30)->default('utm')->index();
            $table->string('click_id', 180)->nullable();
            $table->string('utm_source', 80)->nullable();
            $table->string('utm_medium', 80)->nullable();
            $table->string('utm_campaign', 120)->nullable();
            $table->string('utm_term', 120)->nullable();
            $table->string('landing_path', 255);
            $table->string('user_agent', 400)->nullable();
            $table->boolean('is_bot')->default(false)->index();
            $table->boolean('human_verified')->default(false);
            $table->unsignedSmallInteger('clicks_in_window')->default(1);
            $table->boolean('is_suspicious')->default(false)->index();
            $table->string('flag_reason', 180)->nullable();
            $table->timestamps();
        });

        Schema::create('blocked_ips', function (Blueprint $table) {
            $table->id();
            $table->string('ip_address', 45)->unique();
            $table->string('ip_subnet', 45)->nullable();
            $table->string('reason', 200)->nullable();
            $table->unsignedInteger('blocked_hits')->default(0);
            $table->boolean('is_active')->default(true)->index();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blocked_ips');
        Schema::dropIfExists('ad_clicks');
    }
};
