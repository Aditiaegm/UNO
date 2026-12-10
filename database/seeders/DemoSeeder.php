<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,
            DemoUserSeeder::class,
            DemoItemSeeder::class,
            DemoBookingSeeder::class,
            DemoReviewSeeder::class,
            DemoFavoriteSeeder::class,
            DemoComplaintSeeder::class,
            DemoVerificationSeeder::class,
            DemoOwnerApplicationAndDamageSeeder::class,
            DemoNotificationAndLogSeeder::class,
        ]);
    }
}
