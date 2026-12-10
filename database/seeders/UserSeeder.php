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
                    'city' => 'Jakarta',
                    'province' => 'DKI Jakarta',
                    'bio' => 'Platform Administrator for U.N.O Rental Marketplace.',
                ],
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'owner@uno.test',
                'password' => Hash::make('password123'),
                'role' => 'owner',
                'status' => 'active',
                'is_verified' => true,
                'email_verified_at' => now(),
                'profile' => [
                    'phone' => '081234567890',
                    'address' => 'Jl. Sudirman No. 45',
                    'city' => 'Jakarta Selatan',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '12190',
                    'bio' => 'Trusted camera and outdoor gear owner.',
                ],
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'renter@uno.test',
                'password' => Hash::make('password123'),
                'role' => 'renter',
                'status' => 'active',
                'is_verified' => true,
                'email_verified_at' => now(),
                'profile' => [
                    'phone' => '081987654321',
                    'address' => 'Jl. Dago No. 12',
                    'city' => 'Bandung',
                    'province' => 'Jawa Barat',
                    'postal_code' => '40135',
                    'bio' => 'Frequent renter for photography and travel.',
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
