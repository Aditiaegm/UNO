<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Seeder;

class DemoReviewSeeder extends Seeder
{
    public function run(): void
    {
        $completedBookings = Booking::where('status', 'completed')->take(15)->get();

        $comments = [
            'Barang sesuai deskripsi dan berfungsi dengan baik.',
            'Owner ramah dan proses booking sangat mudah.',
            'Kondisi barang bagus, sangat direkomendasikan.',
            'Pengalaman menyewa cukup memuaskan.',
            'Pengambilan dan pengembalian sangat lancar.',
        ];

        foreach ($completedBookings as $index => $booking) {
            Review::updateOrCreate(
                ['booking_id' => $booking->id, 'reviewer_id' => $booking->renter_id],
                [
                    'item_id' => $booking->item_id,
                    'reviewee_id' => $booking->owner_id,
                    'rating' => ($index % 2 === 0) ? 5 : 4,
                    'comment' => $comments[$index % count($comments)],
                ]
            );
        }
    }
}
