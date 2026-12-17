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
            'owner@uno.test',
        ])->get();

        if ($owners->isEmpty()) {
            return;
        }

        $items = [
            // Photography
            ['title' => 'Canon EOS M50 Mirrorless Kit', 'slug' => 'canon-eos-m50', 'category' => 'photography', 'price' => 150000, 'city' => 'Karawang Barat', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Sony A6400 Creator Kit', 'slug' => 'sony-a6400', 'category' => 'photography', 'price' => 200000, 'city' => 'Telukjambe Timur', 'condition' => 'new', 'status' => 'available'],
            ['title' => 'DJI Mini 3 Pro Drone', 'slug' => 'dji-mini-3-pro', 'category' => 'photography', 'price' => 250000, 'city' => 'Telukjambe Barat', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'GoPro Hero 11 Action Cam', 'slug' => 'gopro-hero-11', 'category' => 'photography', 'price' => 90000, 'city' => 'Rengasdengklok', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Manfrotto Carbon Tripod', 'slug' => 'manfrotto-tripod-camera', 'category' => 'photography', 'price' => 25000, 'city' => 'Karawang Timur', 'condition' => 'good', 'status' => 'available'],

            // Electronics & Laptops
            ['title' => 'MacBook Air M2 Laptop', 'slug' => 'macbook-air-m2', 'category' => 'electronics', 'price' => 180000, 'city' => 'Telukjambe Timur', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'iPhone 15 Creator Phone', 'slug' => 'iphone-15', 'category' => 'electronics', 'price' => 120000, 'city' => 'Karawang Barat', 'condition' => 'new', 'status' => 'available'],
            ['title' => 'PlayStation 5 Console Bundle', 'slug' => 'playstation-5', 'category' => 'electronics', 'price' => 100000, 'city' => 'Klari', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Nintendo Switch OLED Pack', 'slug' => 'nintendo-switch-oled', 'category' => 'electronics', 'price' => 80000, 'city' => 'Cikampek', 'condition' => 'like_new', 'status' => 'available'],

            // Tools & Construction Equipment
            ['title' => 'Bosch 18V Cordless Drill Set', 'slug' => 'bosch-drill-machine', 'category' => 'tools', 'price' => 45000, 'city' => 'Klari', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'Karcher High-Pressure Washer', 'slug' => 'karcher-pressure-washer', 'category' => 'tools', 'price' => 65000, 'city' => 'Telukjambe Barat', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'Makita Rotary Hammer & Bit Kit', 'slug' => 'makita-rotary-hammer-kit', 'category' => 'tools', 'price' => 75000, 'city' => 'Kotabaru', 'condition' => 'good', 'status' => 'available'],

            // Outdoor / Camping Equipment
            ['title' => '4-Person Waterproof Camping Tent', 'slug' => 'camping-tent-4p', 'category' => 'outdoor-equipment', 'price' => 55000, 'city' => 'Karawang Timur', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'Portable Power Station 500W', 'slug' => 'portable-power-station-500w', 'category' => 'outdoor-equipment', 'price' => 110000, 'city' => 'Cikampek', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Eiger Hiking Carrier 60L', 'slug' => 'eiger-hiking-carrier-60l', 'category' => 'outdoor-equipment', 'price' => 45000, 'city' => 'Rengasdengklok', 'condition' => 'good', 'status' => 'available'],

            // Sports Equipment
            ['title' => 'Mountain Bike Polygon Trail', 'slug' => 'mountain-bike-polygon', 'category' => 'sports', 'price' => 75000, 'city' => 'Telukjambe Timur', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'Yonex Badminton Pro Set', 'slug' => 'yonex-badminton-pro-set', 'category' => 'sports', 'price' => 35000, 'city' => 'Karawang Barat', 'condition' => 'good', 'status' => 'available'],

            // Household Appliances
            ['title' => 'Cordless Cyclonic Vacuum Cleaner', 'slug' => 'cordless-vacuum-cleaner', 'category' => 'household-appliances', 'price' => 60000, 'city' => 'Kotabaru', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Philips Garment Steamer Pro', 'slug' => 'philips-garment-steamer', 'category' => 'household-appliances', 'price' => 45000, 'city' => 'Karawang Timur', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'Honeywell Portable Air Cooler', 'slug' => 'honeywell-portable-air-cooler', 'category' => 'household-appliances', 'price' => 85000, 'city' => 'Cikampek', 'condition' => 'good', 'status' => 'unavailable'],

            // Event & Party Equipment
            ['title' => 'Epson Full HD Event Projector', 'slug' => 'projector-epson', 'category' => 'event-party-equipment', 'price' => 110000, 'city' => 'Karawang Barat', 'condition' => 'good', 'status' => 'available'],
            ['title' => 'JBL PartyBox Portable Speaker', 'slug' => 'jbl-partybox-speaker', 'category' => 'event-party-equipment', 'price' => 140000, 'city' => 'Klari', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Folding Outdoor Party Table Set', 'slug' => 'folding-party-table-set', 'category' => 'event-party-equipment', 'price' => 55000, 'city' => 'Rengasdengklok', 'condition' => 'good', 'status' => 'available'],

            // Music & Furniture
            ['title' => 'Roland Keyboard FP-30X Stage', 'slug' => 'roland-keyboard-fp-30x', 'category' => 'music', 'price' => 130000, 'city' => 'Telukjambe Barat', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Yamaha Acoustic Guitar Bundle', 'slug' => 'yamaha-acoustic-guitar', 'category' => 'music', 'price' => 35000, 'city' => 'Kotabaru', 'condition' => 'like_new', 'status' => 'available'],
            ['title' => 'Secretlab Ergonomic Work Chair', 'slug' => 'secretlab-gaming-chair', 'category' => 'furniture', 'price' => 60000, 'city' => 'Telukjambe Timur', 'condition' => 'good', 'status' => 'available'],
        ];

        foreach ($items as $index => $data) {
            $category = Category::where('slug', $data['category'])->first();
            if (! $category) {
                continue;
            }

            $owner = $owners[$index % $owners->count()];
            $slug = $data['slug'] ?? Str::slug($data['title']);
            $realJpgPath = "items/real-{$slug}.jpg";

            $item = Item::withTrashed()->updateOrCreate(
                ['slug' => $slug],
                [
                    'owner_id' => $owner->id,
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'description' => "[Demo Seed Data] Sample {$data['title']} listing placed around {$data['city']}, Karawang, West Java for platform demonstration.",
                    'price_per_day' => $data['price'],
                    'deposit_amount' => $data['price'] * 2,
                    'condition' => $data['condition'],
                    'location_city' => $data['city'],
                    // Reset pickup coordinates cleanly so DemoMapLocationsSeeder assigns exact Karawang public hubs
                    'latitude' => null,
                    'longitude' => null,
                    'pickup_location' => null,
                    'location_description' => null,
                    'status' => $data['status'],
                    'min_rental_days' => 1,
                    'max_rental_days' => 14,
                    'rules' => 'Demo rules: Direct handover at public Karawang hub upon Owner approval.',
                    'views_count' => 25 + ($index * 7),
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
            }
        }
    }
}
