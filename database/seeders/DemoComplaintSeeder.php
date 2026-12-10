<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoComplaintSeeder extends Seeder
{
    public function run(): void
    {
        $renters = User::whereIn('email', ['citra@example.com', 'dimas@example.com', 'nadia@example.com'])->get();
        $admin = User::where('email', 'admin@example.com')->first();
        $bookings = Booking::take(8)->get();

        if ($renters->isEmpty() || $bookings->isEmpty()) {
            return;
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="500" height="320" viewBox="0 0 500 320">
  <rect width="500" height="320" fill="#F5F4EF" stroke="#171717" stroke-width="3"/>
  <text x="250" y="145" font-family="Arial, sans-serif" font-size="20" font-weight="bold" fill="#171717" text-anchor="middle">DEMO COMPLAINT EVIDENCE</text>
  <text x="250" y="180" font-family="Arial, sans-serif" font-size="14" fill="#858585" text-anchor="middle">Stored in private Laravel storage</text>
</svg>
SVG;
        Storage::disk('local')->put('complaints/demo-evidence.svg', $svg);

        $complaints = [
            ['code' => 'CMP-DEMO-001', 'status' => 'open', 'subject' => 'Late handover from owner', 'desc' => 'Owner arrived 45 minutes late at pickup point.'],
            ['code' => 'CMP-DEMO-002', 'status' => 'under_review', 'subject' => 'Missing spare battery', 'desc' => 'Spare battery listed in description was missing.'],
            ['code' => 'CMP-DEMO-003', 'status' => 'resolved', 'subject' => 'Unclear pickup location', 'desc' => 'Resolved after owner sent updated pin location.'],
            ['code' => 'CMP-DEMO-004', 'status' => 'dismissed', 'subject' => 'Deposit dispute', 'desc' => 'Reviewed by admin; item returned in normal condition.'],
            ['code' => 'CMP-DEMO-005', 'status' => 'open', 'subject' => 'Minor scratch on body', 'desc' => 'Documenting pre-existing scratch before rental start.'],
            ['code' => 'CMP-DEMO-006', 'status' => 'under_review', 'subject' => 'Charger cable loose', 'desc' => 'Provided charger cable disconnects intermittently.'],
            ['code' => 'CMP-DEMO-007', 'status' => 'resolved', 'subject' => 'Early return coordination', 'desc' => 'Owner and renter agreed on early return schedule.'],
            ['code' => 'CMP-DEMO-008', 'status' => 'open', 'subject' => 'Accessory bag zipper issue', 'desc' => 'Zipper on carrying case was stuck on pickup.'],
        ];

        foreach ($complaints as $index => $data) {
            $booking = $bookings[$index % $bookings->count()];
            $reporter = $renters[$index % $renters->count()];

            $complaint = Complaint::updateOrCreate(
                ['complaint_code' => $data['code']],
                [
                    'booking_id' => $booking->id,
                    'reporter_id' => $reporter->id,
                    'reported_user_id' => $booking->owner_id,
                    'subject' => $data['subject'],
                    'description' => $data['desc'],
                    'status' => $data['status'],
                    'resolution_notes' => in_array($data['status'], ['resolved', 'dismissed'], true) ? 'Handled by Admin UNO.' : null,
                    'resolved_by' => in_array($data['status'], ['resolved', 'dismissed'], true) ? $admin?->id : null,
                    'resolved_at' => in_array($data['status'], ['resolved', 'dismissed'], true) ? now()->subDay() : null,
                ]
            );

            ComplaintAttachment::firstOrCreate(
                ['complaint_id' => $complaint->id, 'file_name' => 'demo-evidence.svg'],
                [
                    'file_path' => 'complaints/demo-evidence.svg',
                    'file_type' => 'image/svg+xml',
                    'file_size' => strlen($svg),
                ]
            );
        }
    }
}
