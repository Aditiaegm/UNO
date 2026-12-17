<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (! Schema::hasColumn('bookings', 'payment_proof_path')) {
                $table->string('payment_proof_path')->nullable()->after('notes');
                $table->string('payment_proof_notes', 255)->nullable()->after('payment_proof_path');
                $table->timestamp('payment_verified_at')->nullable()->after('payment_proof_notes');
                $table->foreignId('payment_verified_by')->nullable()->after('payment_verified_at')->constrained('users')->nullOnDelete();
                $table->string('before_condition_photo_path')->nullable()->after('payment_verified_by');
                $table->string('before_condition_notes', 255)->nullable()->after('before_condition_photo_path');
                $table->string('after_condition_photo_path')->nullable()->after('before_condition_notes');
                $table->string('after_condition_notes', 255)->nullable()->after('after_condition_photo_path');
            }
        });
    }

    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (Schema::hasColumn('bookings', 'payment_verified_by')) {
                $table->dropConstrainedForeignId('payment_verified_by');
            }

            $cols = array_filter([
                Schema::hasColumn('bookings', 'payment_proof_path') ? 'payment_proof_path' : null,
                Schema::hasColumn('bookings', 'payment_proof_notes') ? 'payment_proof_notes' : null,
                Schema::hasColumn('bookings', 'payment_verified_at') ? 'payment_verified_at' : null,
                Schema::hasColumn('bookings', 'before_condition_photo_path') ? 'before_condition_photo_path' : null,
                Schema::hasColumn('bookings', 'before_condition_notes') ? 'before_condition_notes' : null,
                Schema::hasColumn('bookings', 'after_condition_photo_path') ? 'after_condition_photo_path' : null,
                Schema::hasColumn('bookings', 'after_condition_notes') ? 'after_condition_notes' : null,
            ]);

            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
