<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Photography', 'slug' => 'photography', 'icon' => 'bi-camera', 'description' => 'Cameras, drones, lenses, tripods, and action cams.'],
            ['name' => 'Electronics', 'slug' => 'electronics', 'icon' => 'bi-laptop', 'description' => 'Consoles, smartphones, laptops, and projectors.'],
            ['name' => 'Sports', 'slug' => 'sports', 'icon' => 'bi-bicycle', 'description' => 'Mountain bikes, rackets, and fitness gear.'],
            ['name' => 'Outdoor Equipment', 'slug' => 'outdoor-equipment', 'icon' => 'bi-tree', 'description' => 'Camping tents, sleeping bags, and hiking equipment.'],
            ['name' => 'Tools', 'slug' => 'tools', 'icon' => 'bi-tools', 'description' => 'Power drills, workshop tools, and equipment.'],
            ['name' => 'Music', 'slug' => 'music', 'icon' => 'bi-music-note-beamed', 'description' => 'Acoustic guitars, keyboards, and audio gear.'],
            ['name' => 'Furniture', 'slug' => 'furniture', 'icon' => 'bi-lamp', 'description' => 'Gaming chairs, tables, and event furniture.'],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true]
            );
        }
    }
}
