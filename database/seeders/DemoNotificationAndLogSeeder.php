<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoNotificationAndLogSeeder extends Seeder
{
    public function run(): void
    {
        $andi = User::where('email', 'andi@example.com')->first();
        $citra = User::where('email', 'citra@example.com')->first();
        $admin = User::where('email', 'admin@example.com')->first();

        $logs = [
            ['user' => $andi, 'action' => 'item.created', 'desc' => 'Added a new item: Canon EOS M50.'],
            ['user' => $andi, 'action' => 'item.updated', 'desc' => 'Updated item details for Sony A6400.'],
            ['user' => $andi, 'action' => 'booking.approved', 'desc' => 'Approved booking UNO-DEMO-001.'],
            ['user' => $citra, 'action' => 'booking.created', 'desc' => 'Submitted a booking request for Canon EOS M50.'],
            ['user' => $citra, 'action' => 'favorite.added', 'desc' => 'Added DJI Mini 3 Pro to favorites.'],
            ['user' => $citra, 'action' => 'review.submitted', 'desc' => 'Submitted a 5-star review.'],
            ['user' => $admin, 'action' => 'verification.approved', 'desc' => 'Approved user KTP verification for Citra Amelia.'],
            ['user' => $admin, 'action' => 'complaint.resolved', 'desc' => 'Resolved complaint CMP-DEMO-003.'],
        ];

        foreach ($logs as $log) {
            if ($log['user']) {
                ActivityLog::firstOrCreate(
                    ['user_id' => $log['user']->id, 'action' => $log['action'], 'description' => $log['desc']],
                    ['ip_address' => '127.0.0.1']
                );
            }
        }
    }
}
