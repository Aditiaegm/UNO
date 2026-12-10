<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            if (! Schema::hasColumn('complaints', 'category')) {
                $table->string('category', 60)->default('other')->after('reported_user_id');
            }
            if (! Schema::hasColumn('complaints', 'estimated_cost')) {
                $table->decimal('estimated_cost', 12, 2)->nullable()->after('description');
            }
            if (! Schema::hasColumn('complaints', 'internal_notes')) {
                $table->text('internal_notes')->nullable()->after('resolution_notes');
            }
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE complaints MODIFY COLUMN status ENUM('open', 'pending', 'under_review', 'resolved', 'dismissed', 'rejected') NOT NULL DEFAULT 'pending'");
        } else {
            Schema::table('complaints', function (Blueprint $table) {
                $table->string('status', 30)->default('pending')->change();
            });
        }

        // Migrate any existing damage_reports into complaints non-destructively
        if (Schema::hasTable('damage_reports')) {
            $reports = DB::table('damage_reports')->get();
            foreach ($reports as $report) {
                $code = 'DMG-' . str_pad((string) $report->id, 5, '0', STR_PAD_LEFT);
                $exists = DB::table('complaints')->where('complaint_code', $code)->exists();
                if ($exists) {
                    continue;
                }

                $booking = DB::table('bookings')->where('id', $report->booking_id)->first();
                $category = $report->severity === 'lost' ? 'lost_item' : 'damaged_item';
                $statusMap = [
                    'reported' => 'pending',
                    'acknowledged' => 'under_review',
                    'disputed' => 'under_review',
                    'resolved' => 'resolved',
                ];

                $complaintId = DB::table('complaints')->insertGetId([
                    'complaint_code' => $code,
                    'booking_id' => $report->booking_id,
                    'reporter_id' => $report->reporter_id,
                    'reported_user_id' => $booking?->renter_id,
                    'category' => $category,
                    'subject' => ($category === 'lost_item' ? 'Lost Item Report' : 'Damaged Item Report') . ' (' . ucfirst($report->severity) . ')',
                    'description' => $report->description,
                    'estimated_cost' => $report->estimated_cost,
                    'status' => $statusMap[$report->status] ?? 'pending',
                    'internal_notes' => $report->admin_notes,
                    'created_at' => $report->created_at ?? now(),
                    'updated_at' => $report->updated_at ?? now(),
                ]);

                if ($report->evidence_photo_path && Storage::disk('public')->exists($report->evidence_photo_path)) {
                    $privatePath = 'complaints/' . basename($report->evidence_photo_path);
                    Storage::disk('local')->put($privatePath, Storage::disk('public')->get($report->evidence_photo_path));
                    DB::table('complaint_attachments')->insert([
                        'complaint_id' => $complaintId,
                        'file_path' => $privatePath,
                        'file_name' => basename($report->evidence_photo_path),
                        'file_type' => 'image/jpeg',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        Schema::table('complaints', function (Blueprint $table) {
            foreach (['category', 'estimated_cost', 'internal_notes'] as $col) {
                if (Schema::hasColumn('complaints', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
