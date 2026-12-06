<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 24)->nullable()->unique();
            $table->string('personal_id', 24)->nullable()->unique();
            $table->string('role', 20)->default('customer')->index();
            $table->string('account_status', 20)->default('pending')->index();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropUnique(['personal_id']);
            $table->dropIndex(['role']);
            $table->dropIndex(['account_status']);
            $table->dropColumn(['phone', 'personal_id', 'role', 'account_status']);
        });
    }
};
