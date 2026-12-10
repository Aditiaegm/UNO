<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('items', 'deleted_at')) {
            Schema::table('items', function (Blueprint $table) {
                $table->softDeletes();
            });
        }

        Schema::table('owner_applications', function (Blueprint $table) {
            if (! Schema::hasColumn('owner_applications', 'ktp_number')) {
                $table->string('ktp_number', 32)->nullable()->after('description');
            }
            if (! Schema::hasColumn('owner_applications', 'ktp_photo_path')) {
                $table->string('ktp_photo_path')->nullable()->after('ktp_number');
            }
            if (! Schema::hasColumn('owner_applications', 'terms_accepted')) {
                $table->boolean('terms_accepted')->default(false)->after('ktp_photo_path');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE owner_applications MODIFY COLUMN status ENUM('draft', 'pending', 'under_review', 'approved', 'rejected') NOT NULL DEFAULT 'pending'");
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('items', 'deleted_at')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropSoftDeletes();
            });
        }
    }
};
