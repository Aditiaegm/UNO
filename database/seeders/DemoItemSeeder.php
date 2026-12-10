<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoItemSeeder extends Seeder
{
    public function run(): void
    {
        $owners = User::whereIn('email', [
            'andi@example.com',
            'budi@example.com',
            'rina@example.com',
            'hendra@example.com',
        ])->get();

        if ($owners->isEmpty()) {
            return;
        }

        $items = [
            ['title' => 'Canon EOS M50', 'category' => 'photography', 'price' => 150000, 'city' => 'Jakarta Selatan', 'condition' => 'like_new', 'color' => '#171717'],
            ['title' => 'Sony A6400', 'category' => 'photography', 'price' => 200000, 'city' => 'Jakarta Selatan', 'condition' => 'new', 'color' => '#292524'],
            ['title' => 'PlayStation 5', 'category' => 'electronics', 'price' => 100000, 'city' => 'Bandung', 'condition' => 'like_new', 'color' => '#1D4ED8'],
            ['title' => 'iPhone 15', 'category' => 'electronics', 'price' => 120000, 'city' => 'Jakarta Selatan', 'condition' => 'new', 'color' => '#334155'],
            ['title' => 'MacBook Air M2', 'category' => 'electronics', 'price' => 180000, 'city' => 'Bandung', 'condition' => 'like_new', 'color' => '#475569'],
            ['title' => 'DJI Mini 3 Pro', 'category' => 'photography', 'price' => 250000, 'city' => 'Jakarta Selatan', 'condition' => 'like_new', 'color' => '#374151'],
            ['title' => 'Camping Tent 4P', 'category' => 'outdoor-equipment', 'price' => 50000, 'city' => 'Bandung', 'condition' => 'good', 'color' => '#3C8D5A'],
            ['title' => 'Mountain Bike Polygon', 'category' => 'sports', 'price' => 75000, 'city' => 'Bandung', 'condition' => 'good', 'color' => '#15803D'],
            ['title' => 'Projector Epson', 'category' => 'electronics', 'price' => 100000, 'city' => 'Yogyakarta', 'condition' => 'good', 'color' => '#1E3A8A'],
            ['title' => 'Bosch Drill Machine', 'category' => 'tools', 'price' => 40000, 'city' => 'Surabaya', 'condition' => 'good', 'color' => '#B45309'],
            ['title' => 'Yamaha Acoustic Guitar', 'category' => 'music', 'price' => 35000, 'city' => 'Yogyakarta', 'condition' => 'like_new', 'color' => '#78350F'],
            ['title' => 'GoPro Hero 11', 'category' => 'photography', 'price' => 90000, 'city' => 'Bali', 'condition' => 'like_new', 'color' => '#171717'],
            ['title' => 'Secretlab Gaming Chair', 'category' => 'furniture', 'price' => 60000, 'city' => 'Jakarta Selatan', 'condition' => 'good', 'color' => '#404040'],
            ['title' => 'Nintendo Switch OLED', 'category' => 'electronics', 'price' => 80000, 'city' => 'Surabaya', 'condition' => 'like_new', 'color' => '#B91C1C'],
            ['title' => 'Manfrotto Tripod Camera', 'category' => 'photography', 'price' => 25000, 'city' => 'Jakarta Selatan', 'condition' => 'good', 'color' => '#525252'],
            ['title' => 'Portable Power Station 500W', 'category' => 'outdoor-equipment', 'price' => 110000, 'city' => 'Bandung', 'condition' => 'like_new', 'color' => '#0F766E'],
            ['title' => 'Eiger Hiking Carrier 60L', 'category' => 'outdoor-equipment', 'price' => 45000, 'city' => 'Yogyakarta', 'condition' => 'good', 'color' => '#3F6212'],
            ['title' => 'Roland Keyboard FP-30X', 'category' => 'music', 'price' => 130000, 'city' => 'Jakarta Selatan', 'condition' => 'like_new', 'color' => '#27272A'],
            ['title' => 'Yonex Badminton Pro Set', 'category' => 'sports', 'price' => 35000, 'city' => 'Surabaya', 'condition' => 'good', 'color' => '#1E40AF'],
            ['title' => 'Karcher Pressure Washer', 'category' => 'tools', 'price' => 65000, 'city' => 'Bandung', 'condition' => 'good', 'color' => '#A16207'],
        ];

        foreach ($items as $index => $data) {
            $category = Category::where('slug', $data['category'])->first();
            if (! $category) {
                continue;
            }

            $owner = $owners[$index % $owners->count()];
            $slug = Str::slug($data['title']);
            $realJpgPath = "items/real-{$slug}.jpg";
            $svgPath = "items/demo-{$slug}.svg";

            $item = Item::updateOrCreate(
                ['slug' => $slug],
                [
                    'owner_id' => $owner->id,
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'description' => "Well-maintained {$data['title']} ready for daily rental in {$data['city']}. Ideal for creative projects, events, or weekend trips.",
                    'price_per_day' => $data['price'],
                    'deposit_amount' => $data['price'] * 2,
                    'condition' => $data['condition'],
                    'location_city' => $data['city'],
                    'status' => 'available',
                    'min_rental_days' => 1,
                    'max_rental_days' => 14,
                    'rules' => 'Handle with care. Return on agreed time. Direct payment with Owner.',
                    'views_count' => 25 + ($index * 9),
                ]
            );

            if (Storage::disk('public')->exists($realJpgPath)) {
                $existingDemo = $item->photos()->where('photo_path', 'like', 'items/demo-%')->first();
                if ($existingDemo) {
                    $existingDemo->update(['photo_path' => $realJpgPath, 'is_primary' => true]);
                } elseif (! $item->photos()->exists()) {
                    ItemPhoto::create([
                        'item_id' => $item->id,
                        'photo_path' => $realJpgPath,
                        'is_primary' => true,
                        'sort_order' => 0,
                    ]);
                }
            } elseif (! $item->photos()->exists()) {
                $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480">
  <rect width="640" height="480" fill="{$data['color']}"/>
  <rect x="28" y="28" width="584" height="424" fill="none" stroke="#F5E642" stroke-width="2"/>
  <text x="320" y="220" font-family="Arial, sans-serif" font-size="30" font-weight="bold" fill="#FFFFFF" text-anchor="middle">{$data['title']}</text>
  <text x="320" y="262" font-family="Arial, sans-serif" font-size="16" fill="#F5E642" text-anchor="middle">U.N.O • {$category->name} • {$data['city']}</text>
</svg>
SVG;
                Storage::disk('public')->put($svgPath, $svg);
                ItemPhoto::create([
                    'item_id' => $item->id,
                    'photo_path' => $svgPath,
                    'is_primary' => true,
                    'sort_order' => 0,
                ]);
            }
        }
    }
}
