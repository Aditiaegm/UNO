<?php

namespace Tests\Feature\Api;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MapsFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_maps_web_route_requires_authentication_and_renders_for_renter(): void
    {
        $this->get('/maps')->assertRedirect('/login');

        $renter = User::create([
            'name' => 'Map Renter',
            'email' => 'maprenter@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
        ]);

        $this->actingAs($renter)
            ->get('/maps')
            ->assertStatus(200)
            ->assertSee('unoMapsExploreRoot')
            ->assertSee('unoMapCanvas');
    }

    public function test_maps_items_endpoint_filters_and_hides_private_residential_addresses(): void
    {
        $owner = User::create([
            'name' => 'Map Owner',
            'email' => 'mapowner@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
            'is_verified' => true,
        ]);

        $photoCat = Category::create([
            'name' => 'Photography',
            'slug' => 'photography',
            'is_active' => true,
        ]);

        // Item 1: Valid public pickup spot in Kemang, South Jakarta
        Item::create([
            'owner_id' => $owner->id,
            'category_id' => $photoCat->id,
            'title' => 'Sony A7 IV Kit',
            'slug' => 'sony-a7-iv-kit',
            'description' => 'Cinema mirrorless kit.',
            'price_per_day' => 250000,
            'deposit_amount' => 500000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta Selatan',
            'location_address' => 'SECRET HOME STREET JL RAHASIA 99',
            'latitude' => -6.2608000,
            'longitude' => 106.8130000,
            'pickup_location' => 'Kemang Village Plaza Lobby',
            'location_description' => 'Meet near north Starbucks entrance.',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
        ]);

        // Item 2: Far away in Bandung
        Item::create([
            'owner_id' => $owner->id,
            'category_id' => $photoCat->id,
            'title' => 'Canon R6 Bandung',
            'slug' => 'canon-r6-bandung',
            'description' => 'Full frame body.',
            'price_per_day' => 220000,
            'deposit_amount' => 400000,
            'condition' => 'good',
            'location_city' => 'Bandung',
            'latitude' => -6.8981000,
            'longitude' => 107.6128000,
            'pickup_location' => 'Dago Cikapayang Plaza',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
        ]);

        // Item 3: Missing public pickup location -> excluded from Maps
        Item::create([
            'owner_id' => $owner->id,
            'category_id' => $photoCat->id,
            'title' => 'Unpinned Lens',
            'slug' => 'unpinned-lens',
            'description' => 'No map coordinates set.',
            'price_per_day' => 90000,
            'deposit_amount' => 100000,
            'condition' => 'good',
            'location_city' => 'Jakarta Selatan',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 5,
        ]);

        $response = $this->getJson('/api/maps/items?category=photography&min_price=200000');
        $response->assertOk()
            ->assertJsonCount(2, 'data');

        $jsonText = $response->getContent();
        $this->assertStringNotContainsString('SECRET HOME STREET JL RAHASIA 99', (string) $jsonText);

        // Nearby query centered at Kemang with 10km radius returns ONLY Sony A7 IV Kit
        $nearby = $this->getJson('/api/maps/items/nearby?latitude=-6.2610&longitude=106.8132&radius=10');
        $nearby->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Sony A7 IV Kit')
            ->assertJsonPath('data.0.pickup_location', 'Kemang Village Plaza Lobby');

        // Single map item detail also excludes private street address
        $single = $this->getJson('/api/maps/items/sony-a7-iv-kit?latitude=-6.2610&longitude=106.8132');
        $single->assertOk()
            ->assertJsonPath('data.title', 'Sony A7 IV Kit')
            ->assertJsonPath('data.location_description', 'Meet near north Starbucks entrance.');
        $this->assertStringNotContainsString('SECRET HOME STREET JL RAHASIA 99', (string) $single->getContent());
    }

    public function test_only_listing_owner_can_update_pickup_location_via_api(): void
    {
        $owner = User::create([
            'name' => 'Real Owner',
            'email' => 'realowner@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
        ]);

        $otherOwner = User::create([
            'name' => 'Other Owner',
            'email' => 'otherowner@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
        ]);

        $cat = Category::create(['name' => 'Tools', 'slug' => 'tools', 'is_active' => true]);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $cat->id,
            'title' => 'Bosch Cordless Drill',
            'slug' => 'bosch-drill',
            'description' => '18V drill kit.',
            'price_per_day' => 75000,
            'deposit_amount' => 150000,
            'condition' => 'good',
            'location_city' => 'Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
        ]);

        $otherToken = $otherOwner->createToken('test')->plainTextToken;
        $this->withToken($otherToken)
            ->putJson("/api/items/{$item->id}/location", [
                'latitude' => -6.9000,
                'longitude' => 107.6100,
                'pickup_location' => 'Hijacked Pin',
            ])
            ->assertStatus(403);

        // Reset resolved Sanctum guard cache between distinct bearer identities in the same test process
        $this->app->make('auth')->forgetGuards();

        $ownerToken = $owner->createToken('test')->plainTextToken;
        // Invalid coordinates rejected cleanly
        $this->withToken($ownerToken)
            ->putJson("/api/items/{$item->id}/location", [
                'latitude' => 120.5,
                'longitude' => 107.6100,
                'pickup_location' => 'Out of range pin',
            ])
            ->assertStatus(422);

        $this->withToken($ownerToken)
            ->putJson("/api/items/{$item->id}/location", [
                'latitude' => -6.9175,
                'longitude' => 107.6091,
                'pickup_location' => 'Braga CityWalk Drop-off',
                'location_description' => 'Wait near ground main gate.',
                'location_city' => 'Bandung',
            ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.pickup_location', 'Braga CityWalk Drop-off');

        $this->assertDatabaseHas('items', [
            'id' => $item->id,
            'pickup_location' => 'Braga CityWalk Drop-off',
        ]);
    }
}
