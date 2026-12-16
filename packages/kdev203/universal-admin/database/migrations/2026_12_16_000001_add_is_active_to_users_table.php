<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $table = $this->usersTable();

        if (! Schema::hasColumn($table, 'is_active')) {
            Schema::table($table, function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->index();
            });
        }
    }

    public function down(): void
    {
        $table = $this->usersTable();

        if (Schema::hasColumn($table, 'is_active')) {
            Schema::table($table, function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }

    private function usersTable(): string
    {
        $model = config('auth.providers.users.model');

        return (new $model)->getTable();
    }
};