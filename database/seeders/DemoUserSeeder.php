<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $demoPassword = Hash::make('password123');

        $users = [
            ['name' => 'Demo Owner Barat (Andi)', 'email' => 'andi@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Karawang Barat', 'phone' => '081211112222'],
            ['name' => 'Demo Owner Telukjambe (Budi)', 'email' => 'budi@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Telukjambe Timur', 'phone' => '081233334444'],
            ['name' => 'Demo Owner Klari (Rina)', 'email' => 'rina@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Klari', 'phone' => '081244445555'],
            ['name' => 'Demo Owner Cikampek (Hendra)', 'email' => 'hendra@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Cikampek', 'phone' => '081266667777'],
            ['name' => 'Demo Renter Karawang (Citra)', 'email' => 'citra@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Karawang Timur', 'phone' => '081255556666'],
            ['name' => 'Demo Renter Galuh (Dimas)', 'email' => 'dimas@example.com', 'role' => 'renter', 'is_verified' => false, 'city' => 'Telukjambe Barat', 'phone' => '081277778888'],
            ['name' => 'Demo Renter Kosambi (Nadia)', 'email' => 'nadia@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Klari', 'phone' => '081288889999'],
            ['name' => 'Demo Renter Utara (Fajar)', 'email' => 'fajar@example.com', 'role' => 'renter', 'is_verified' => false, 'city' => 'Rengasdengklok', 'phone' => '081299990000'],
            ['name' => 'Demo Renter Kotabaru (Sari)', 'email' => 'sari@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Kotabaru', 'phone' => '081311110000'],
            ['name' => 'Admin UNO Demo', 'email' => 'admin@example.com', 'role' => 'admin', 'is_verified' => true, 'city' => 'Karawang Barat', 'phone' => '081100009999'],
        ];

        foreach ($users as $data) {
            $user = User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'role' => $data['role'],
                    'status' => 'active',
                    'is_verified' => $data['is_verified'],
                    'password' => $demoPassword,
                    'email_verified_at' => now(),
                ]
            );

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $data['phone'],
                    'city' => $data['city'],
                    'province' => 'Jawa Barat',
                    'address' => '[Demo Profile] Area ' . $data['city'] . ', Karawang',
                    'bio' => '[Demo Account] Seeded test account for U.N.O Karawang sandbox workflows.',
                ]
            );

            UserRole::firstOrCreate(['user_id' => $user->id, 'role' => $data['role']]);
            if ($data['role'] === 'owner') {
                UserRole::firstOrCreate(['user_id' => $user->id, 'role' => 'renter']);
            }
        }
    }
}
