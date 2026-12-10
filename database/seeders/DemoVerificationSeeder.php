<?php

namespace Database\Seeders;

use App\Models\IdentityVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DemoVerificationSeeder extends Seeder
{
    public function run(): void
    {
        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="500" height="300" viewBox="0 0 500 300">
  <rect width="500" height="300" rx="16" fill="#E3F2FD" stroke="#1565C0" stroke-width="3"/>
  <text x="250" y="60" font-family="Arial, sans-serif" font-size="22" font-weight="bold" fill="#0D47A1" text-anchor="middle">DEMO KTP PLACEHOLDER</text>
  <text x="250" y="130" font-family="Arial, sans-serif" font-size="16" fill="#333333" text-anchor="middle">NIK: 3171000000000000 (SIMULATION)</text>
  <text x="250" y="170" font-family="Arial, sans-serif" font-size="14" fill="#555555" text-anchor="middle">For U.N.O Development &amp; UI Demo Only</text>
</svg>
SVG;
        Storage::disk('local')->put('ktp/demo-ktp.svg', $svg);

        $andi = User::where('email', 'andi@example.com')->first();
        $citra = User::where('email', 'citra@example.com')->first();
        $dimas = User::where('email', 'dimas@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();

        if ($andi) {
            IdentityVerification::updateOrCreate(
                ['user_id' => $andi->id],
                [
                    'ktp_number' => '3171000000000001',
                    'full_name_on_ktp' => 'Andi Pratama',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'status' => 'approved',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(5),
                ]
            );
        }

        if ($citra) {
            IdentityVerification::updateOrCreate(
                ['user_id' => $citra->id],
                [
                    'ktp_number' => '3171000000000002',
                    'full_name_on_ktp' => 'Citra Amelia',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'status' => 'approved',
                    'reviewed_by' => $admin?->id,
                    'reviewed_at' => now()->subDays(3),
                ]
            );
        }

        if ($dimas) {
            IdentityVerification::updateOrCreate(
                ['user_id' => $dimas->id],
                [
                    'ktp_number' => '3171000000000003',
                    'full_name_on_ktp' => 'Dimas Saputra',
                    'ktp_photo_path' => 'ktp/demo-ktp.svg',
                    'status' => 'pending',
                ]
            );
        }
    }
}
