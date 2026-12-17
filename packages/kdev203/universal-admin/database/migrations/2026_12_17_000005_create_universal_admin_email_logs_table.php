<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('universal_admin_email_logs', function (Blueprint $table) {
            $table->id();
            $table->string('status', 20)->index();          // pending, sent, failed, blocked
            $table->string('to_address', 1000)->nullable();
            $table->string('from_address', 500)->nullable();
            $table->string('subject', 500)->nullable();
            $table->string('template', 100)->nullable()->index();
            $table->longText('body')->nullable();
            $table->text('error')->nullable();
            $table->timestamps();

            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('universal_admin_email_logs');
    }
};