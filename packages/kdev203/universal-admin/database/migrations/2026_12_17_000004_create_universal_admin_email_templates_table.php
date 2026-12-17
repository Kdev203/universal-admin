<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('universal_admin_email_templates', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('name', 150);
            $table->string('subject');
            $table->longText('body');
            $table->json('variables')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Ek default template, taaki shuru se kuch dekhne ko mile
        DB::table('universal_admin_email_templates')->insert([
            'slug' => 'welcome',
            'name' => 'Welcome Email',
            'subject' => 'Welcome to {{ app_name }}, {{ name }}!',
            'body' => <<<'HTML'
<div style="font-family: Arial, sans-serif; max-width: 560px; margin: 0 auto; padding: 24px; color: #1f2937;">
  <h2 style="margin: 0 0 16px;">Welcome to {{ app_name }}, {{ name }}!</h2>
  <p>Your account has been created. You can sign in anytime to get started.</p>
  <p style="margin-top: 24px; color: #6b7280; font-size: 13px;">&copy; {{ current_year }} {{ app_name }}</p>
</div>
HTML,
            'variables' => json_encode(['name']),
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('universal_admin_email_templates');
    }
};