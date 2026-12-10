<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoBookingSeeder extends Seeder
{
    public function run(): void
    {
        $items = Item::all();
        $renters = User::whereIn('email', [
            'citra@example.com',
            'dimas@example.com',
            'nadia@example.com',
            'fajar@example.com',
            'sari@example.com',
        ])->get();

        if ($items->isEmpty() || $renters->isEmpty()) {
            return;
        }

        $statuses = [
            'completed', 'completed', 'completed', 'completed', 'completed',
            'completed', 'completed', 'completed', 'completed', 'completed',
            'completed', 'completed', 'completed', 'completed', 'completed',
            'approved', 'approved', 'approved', 'approved',
            'pending', 'pending', 'pending', 'pending',
            'active', 'active',
            'rejected', 'rejected',
            'cancelled', 'cancelled',
            'expired',
        ];

        foreach ($statuses as $index => $status) {
            $item = $items[$index % $items->count()];
            $renter = $renters[$index % $renters->count()];
            $code = 'UNO-DEMO-' . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT);

            $days = ($index % 4) + 2;
            if (in_array($status, ['completed', 'rejected', 'cancelled', 'expired'], true)) {
                $start = now()->subDays(10 + $index);
            } elseif ($status === 'active') {
                $start = now()->subDays(1);
            } else {
                $start = now()->addDays(2 + ($index % 6));
            }
            $end = (clone $start)->addDays($days - 1);
            $estimatedTotal = $days * (float) $item->price_per_day;

            Booking::updateOrCreate(
                ['booking_code' => $code],
                [
                    'item_id' => $item->id,
                    'renter_id' => $renter->id,
                    'owner_id' => $item->owner_id,
                    'start_date' => $start->toDateString(),
                    'end_date' => $end->toDateString(),
                    'total_days' => $days,
                    'price_per_day' => $item->price_per_day,
                    'estimated_total' => $estimatedTotal,
                    'deposit_amount' => $item->deposit_amount,
                    'status' => $status,
                    'notes' => 'Demo booking #' . ($index + 1),
                    'rejection_reason' => $status === 'rejected' ? 'Item scheduled for maintenance.' : null,
                    'cancellation_reason' => $status === 'cancelled' ? 'Schedule changed by renter.' : null,
                    'owner_deadline_at' => $status === 'pending' ? now()->addHours(18) : now()->subDays(1),
                    'approved_at' => in_array($status, ['approved', 'active', 'completed'], true) ? now()->subDays(2) : null,
                    'completed_at' => $status === 'completed' ? $end : null,
                ]
            );
        }
    }
}
