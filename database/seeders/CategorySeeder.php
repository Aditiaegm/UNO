<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Photography', 'slug' => 'photography', 'icon' => 'camera', 'description' => 'Cameras, drones, lenses, tripods, and action cams.'],
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'laptop', 'description' => 'Laptops, consoles, tablets, and digital devices.'],
            ['name' => 'Tools', 'slug' => 'tools', 'icon' => 'wrench', 'description' => 'Cordless drills, pressure washers, and construction tools.'],
            ['name' => 'Outdoor Equipment', 'slug' => 'outdoor-equipment', 'icon' => 'tent', 'description' => 'Camping tents, power stations, backpacks, and field tables.'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'bike', 'description' => 'Mountain bikes, badminton rackets, and athletic gear.'],
            ['name' => 'Household Appliances', 'slug' => 'household-appliances', 'icon' => 'plug', 'description' => 'Vacuum cleaners, garment steamers, coolers, and home appliances.'],
            ['name' => 'Event & Party Equipment', 'slug' => 'event-party-equipment', 'icon' => 'sparkles', 'description' => 'Projectors, party speakers, folding tables, and event setups.'],
            ['name' => 'Music', 'slug' => 'music', 'icon' => 'music', 'description' => 'Acoustic guitars, stage keyboards, and audio instruments.'],
            ['name' => 'Furniture', 'slug' => 'furniture', 'icon' => 'armchair', 'description' => 'Ergonomic chairs, folding tables, and event seating.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true]
            );
        }
    }
}
