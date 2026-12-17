<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('universal_admin_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('user_id', 64)->nullable()->index();
            $table->string('causer_name')->nullable();          // user delete ho jaye tab bhi naam bacha rahe
            $table->string('event', 50)->index();
            $table->string('description', 500);
            $table->string('subject_type')->nullable();
            $table->string('subject_id', 64)->nullable();
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->nullable()->index();

            $table->index(['subject_type', 'subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('universal_admin_activity_logs');
    }
};