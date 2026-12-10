<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\DamageReport;
use App\Models\OwnerApplication;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOwnerApplicationAndDamageSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@example.com')->first();
        $andi = User::where('email', 'andi@example.com')->first();
        $dimas = User::where('email', 'dimas@example.com')->first();
        $nadia = User::where('email', 'nadia@example.com')->first();
        $fajar = User::where('email', 'fajar@example.com')->first();

        if ($andi) {
            OwnerApplication::updateOrCreate(
                ['user_id' => $andi->id, 'business_name' => 'Andi Gear Rental'],
                [
                    'description' => 'Cameras, drones, and photography equipment.',
                    'ktp_number' => '3171000000000001',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'terms_accepted' => true,
                    'status' => 'approved',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(5),
                ]
            );
        }

        if ($dimas) {
            OwnerApplication::updateOrCreate(
                ['user_id' => $dimas->id, 'business_name' => 'Dimas Outdoor Surabaya'],
                [
                    'description' => 'Camping tents and cycling gear.',
                    'ktp_number' => '3578000000000002',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'terms_accepted' => true,
                    'status' => 'pending',
                ]
            );
        }

        if ($nadia) {
            OwnerApplication::updateOrCreate(
                ['user_id' => $nadia->id, 'business_name' => 'Nadia Studio Bandung'],
                [
                    'description' => 'Audio and lighting equipment.',
                    'ktp_number' => '3273000000000003',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'terms_accepted' => true,
                    'status' => 'under_review',
                ]
            );
        }

        if ($fajar) {
            OwnerApplication::updateOrCreate(
                ['user_id' => $fajar->id, 'business_name' => 'Fajar Tools'],
                [
                    'description' => 'Power tools.',
                    'ktp_number' => '3374000000000004',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'terms_accepted' => true,
                    'status' => 'rejected',
                    'rejection_reason' => 'KTP image was blurry. Please re-upload.',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(2),
                ]
            );
        }

        $completed = Booking::where('status', 'completed')->first();
        if ($completed) {
            DamageReport::firstOrCreate(
                ['booking_id' => $completed->id, 'item_id' => $completed->item_id],
                [
                    'reporter_id' => $completed->owner_id,
                    'severity' => 'minor',
                    'description' => 'Small scuff mark on lens cap.',
                    'estimated_cost' => 50000,
                    'status' => 'acknowledged',
                    'admin_notes' => 'Resolved directly between Owner and Renter.',
                ]
            );
        }
    }
}
