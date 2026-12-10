<?php

namespace Database\Seeders;

use App\Models\Favorite;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoFavoriteSeeder extends Seeder
{
    public function run(): void
    {
        $citra = User::where('email', 'citra@example.com')->first();
        $dimas = User::where('email', 'dimas@example.com')->first();
        $items = Item::take(6)->get();

        if (! $citra || ! $dimas || $items->isEmpty()) {
            return;
        }

        foreach ($items->take(4) as $item) {
            Favorite::firstOrCreate(['user_id' => $citra->id, 'item_id' => $item->id]);
        }

        foreach ($items->skip(2)->take(3) as $item) {
            Favorite::firstOrCreate(['user_id' => $dimas->id, 'item_id' => $item->id]);
        }
    }
}
