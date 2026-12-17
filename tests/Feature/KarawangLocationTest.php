<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Database\Seeders\DemoItemSeeder;
use Database\Seeders\DemoMapLocationsSeeder;
use Database\Seeders\DemoUserSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class KarawangLocationTest extends TestCase
{
    use RefreshDatabase;

    public function test_marketplace_default_location_and_maps_config_endpoint(): void
    {
        $this->assertEquals('Karawang', config('marketplace.default_location.name'));
        $this->assertEquals(25, config('marketplace.default_location.radius_km'));

        $response = $this->getJson('/api/maps/config');

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.default_location.name', 'Karawang')
            ->assertJsonPath('data.default_location.radius_km', 25)
            ->assertJsonPath('data.radius_options', [1, 5, 10, 25, 50, 100]);

        $hubCities = collect($response->json('data.area_hubs'))->pluck('city')->all();
        foreach ([
            'Karawang Barat',
            'Karawang Timur',
            'Telukjambe Timur',
            'Telukjambe Barat',
            'Klari',
            'Cikampek',
            'Rengasdengklok',
            'Kotabaru',
        ] as $expectedArea) {
            $this->assertContains($expectedArea, $hubCities);
        }
    }

    public function test_karawang_demo_seeders_cover_all_eight_areas_and_categories_with_demo_labels(): void
    {
        $this->seed([
            CategorySeeder::class,
            UserSeeder::class,
            DemoUserSeeder::class,
            DemoItemSeeder::class,
            DemoMapLocationsSeeder::class,
        ]);

        foreach ([
            'photography',
            'electronics',
            'tools',
            'outdoor-equipment',
            'sports',
            'household-appliances',
            'event-party-equipment',
        ] as $catSlug) {
            $this->assertDatabaseHas('categories', ['slug' => $catSlug, 'is_active' => true]);
        }

        $seededCities = Item::pluck('location_city')->unique()->all();
        foreach ([
            'Karawang Barat',
            'Karawang Timur',
            'Telukjambe Timur',
            'Telukjambe Barat',
            'Klari',
            'Cikampek',
            'Rengasdengklok',
            'Kotabaru',
        ] as $area) {
            $this->assertContains($area, $seededCities);
        }

        $sample = Item::firstOrFail();
        $this->assertStringContainsString('[Demo Seed Data]', $sample->description);
        $this->assertNotNull($sample->latitude);
        $this->assertNotNull($sample->longitude);
        $this->assertNotEmpty($sample->pickup_location);

        // Initial 25km search around Karawang captures seeded Karawang listings with distance computed
        $mapsRes = $this->getJson('/api/maps/items?latitude=-6.3061&longitude=107.3022&radius=25');
        $mapsRes->assertOk()
            ->assertJsonPath('meta.radius_km', 25)
            ->assertJsonPath('meta.default_location.name', 'Karawang');

        $this->assertGreaterThanOrEqual(20, count($mapsRes->json('data')));
    }

    public function test_explore_and_maps_prioritize_karawang_while_allowing_manual_other_city_expansion(): void
    {
        $this->seed([
            CategorySeeder::class,
            UserSeeder::class,
            DemoUserSeeder::class,
            DemoItemSeeder::class,
            DemoMapLocationsSeeder::class,
        ]);

        $owner = User::where('email', 'owner@uno.test')->firstOrFail();
        $category = Category::where('slug', 'photography')->firstOrFail();

        // Add an expansion-city listing in Bandung (~70 km away from Karawang)
        Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Sony Cinema FX3 Bandung Hub',
            'slug' => 'sony-cinema-fx3-bandung',
            'description' => 'Sample expansion city listing in Bandung.',
            'price_per_day' => 450000,
            'condition' => 'like_new',
            'location_city' => 'Bandung',
            'latitude' => -6.8981,
            'longitude' => 107.6128,
            'pickup_location' => 'Taman Cikapayang Hub, Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 10,
            'created_at' => now()->addMinute(),
            'updated_at' => now()->addMinute(),
        ]);

        // 1. Mobile & Web Explore prioritize Karawang items first even when Bandung item has newer timestamp
        $apiExplore = $this->getJson('/api/v1/items');
        $apiExplore->assertOk();
        $firstCity = $apiExplore->json('data.0.location_city');
        $this->assertNotEquals('Bandung', $firstCity);

        $this->get('/explore')
            ->assertStatus(200)
            ->assertSee('Karawang Barat');

        // 2. Manual city filter finds Bandung immediately
        $this->get('/explore?city=Bandung')
            ->assertStatus(200)
            ->assertSee('Sony Cinema FX3 Bandung Hub');

        $this->getJson('/api/v1/items?city=Bandung')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'sony-cinema-fx3-bandung');

        // 3. Maps 25 km radius excludes Bandung; expanding to 100 km includes Bandung
        $within25 = $this->getJson('/api/maps/items?latitude=-6.3061&longitude=107.3022&radius=25');
        $this->assertNotContains('sony-cinema-fx3-bandung', collect($within25->json('data'))->pluck('slug')->all());

        $within100 = $this->getJson('/api/maps/items?latitude=-6.3061&longitude=107.3022&radius=100');
        $this->assertContains('sony-cinema-fx3-bandung', collect($within100->json('data'))->pluck('slug')->all());

        // 4. Web Maps canvas contains Karawang default center & 25 km radius attributes
        $renter = User::where('email', 'renter@uno.test')->firstOrFail();
        $this->actingAs($renter)->get('/maps')
            ->assertStatus(200)
            ->assertSee('data-default-lat="-6.3061"', false)
            ->assertSee('data-default-lng="107.3022"', false)
            ->assertSee('data-default-radius="25"', false);
    }
}
