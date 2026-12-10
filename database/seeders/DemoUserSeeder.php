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
            ['name' => 'Andi Pratama', 'email' => 'andi@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Jakarta Selatan', 'phone' => '081211112222'],
            ['name' => 'Budi Santoso', 'email' => 'budi@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Bandung', 'phone' => '081233334444'],
            ['name' => 'Rina Kusuma', 'email' => 'rina@example.com', 'role' => 'owner', 'is_verified' => true, 'city' => 'Yogyakarta', 'phone' => '081244445555'],
            ['name' => 'Hendra Wijaya', 'email' => 'x', 'role' => 'owner', 'is_verified' => true, 'city' => 'Surabaya', 'phone' => '081266667777'],
            ['name' => 'Citra Amelia', 'email' => 'citra@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Jakarta Pusat', 'phone' => '081255556666'],
            ['name' => 'Dimas Saputra', 'email' => 'dimas@example.com', 'role' => 'renter', 'is_verified' => false, 'city' => 'Surabaya', 'phone' => '081277778888'],
            ['name' => 'Nadia Putri', 'email' => 'nadia@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Bandung', 'phone' => '081288889999'],
            ['name' => 'Fajar Nugroho', 'email' => 'fajar@example.com', 'role' => 'renter', 'is_verified' => false, 'city' => 'Semarang', 'phone' => '081299990000'],
            ['name' => 'Sari Lestari', 'email' => 'sari@example.com', 'role' => 'renter', 'is_verified' => true, 'city' => 'Bali', 'phone' => '081311110000'],
            ['name' => 'Admin UNO', 'email' => 'admin@example.com', 'role' => 'admin', 'is_verified' => true, 'city' => 'Jakarta', 'phone' => '081100009999'],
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
                    'province' => 'Indonesia',
                    'address' => 'Jl. Contoh No. ' . $user->id . ', ' . $data['city'],
                ]
            );

            UserRole::firstOrCreate(['user_id' => $user->id, 'role' => $data['role']]);
            if ($data['role'] === 'owner') {
                UserRole::firstOrCreate(['user_id' => $user->id, 'role' => 'renter']);
            }
        }
    }
}
