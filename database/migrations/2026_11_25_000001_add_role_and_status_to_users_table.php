<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['owner', 'renter', 'admin'])->default('renter')->after('email');
            $table->enum('status', ['active', 'suspended', 'banned'])->default('active')->after('role');
            $table->boolean('is_verified')->default(false)->after('status');
            $table->timestamp('last_login_at')->nullable()->after('is_verified');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'status', 'is_verified', 'last_login_at']);
        });
    }
};
