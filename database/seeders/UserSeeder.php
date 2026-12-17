<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $users = [
            [
                'name' => 'Admin U.N.O',
                'email' => 'admin@uno.test',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'status' => 'active',
                'is_verified' => true,
                'email_verified_at' => now(),
                'profile' => [
                    'phone' => '081100000001',
                    'city' => 'Karawang Barat',
                    'province' => 'Jawa Barat',
                    'bio' => '[Demo Admin] Platform Administrator for U.N.O Karawang Rental Marketplace.',
                ],
            ],
            [
                'name' => 'Demo Owner Karawang',
                'email' => 'owner@uno.test',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'status' => 'active',
                'is_verified' => true,
                'email_verified_at' => now(),
                'profile' => [
                    'phone' => '081234567890',
                    'address' => 'Demo Hub - Alun-Alun Karawang Barat',
                    'city' => 'Karawang Barat',
                    'province' => 'Jawa Barat',
                    'postal_code' => '41311',
                    'bio' => '[Demo Account] Sample camera and outdoor equipment owner profile.',
                ],
            ],
            [
                'name' => 'Demo Renter Karawang',
                'email' => 'renter@uno.test',
                'password' => Hash::make('password123'),
                'role' => 'renter',
                'status' => 'active',
                'is_verified' => true,
                'email_verified_at' => now(),
                'profile' => [
                    'phone' => '081987654321',
                    'address' => 'Demo Hub - Telukjambe Timur, Karawang',
                    'city' => 'Telukjambe Timur',
                    'province' => 'Jawa Barat',
                    'postal_code' => '41361',
                    'bio' => '[Demo Account] Sample Karawang renter account.',
                ],
            ],
        ];

        foreach ($users as $data) {
            $profileData = $data['profile'];
            unset($data['profile']);

            $user = User::updateOrCreate(
                ['email' => $data['email']],
                $data
            );

            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
        }
    }
}
