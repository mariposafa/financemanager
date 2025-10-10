<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('google_id')->nullable()->after('email');
            $table->enum('role', ['superadmin', 'admin', 'user'])->default('user')->after('google_id');
            $table->boolean('is_online')->default(false)->after('role');
            $table->timestamp('last_activity')->nullable()->after('is_online');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['google_id', 'role', 'is_online', 'last_activity']);
        });
    }
};