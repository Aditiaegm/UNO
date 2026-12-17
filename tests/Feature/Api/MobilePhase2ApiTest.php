<?php

namespace Tests\Feature\Api;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemAvailability;
use App\Models\Review;
use App\Models\User;
use App\Models\UserProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MobilePhase2ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_mobile_register_creates_user_profile_and_sanctum_token(): void
    {
        $response = $this->postJson('/api/v1/auth/register', [
            'name' => 'Mobile Renter',
            'email' => 'mobilerenter@uno.test',
            'phone' => '081234567890',
            'role' => 'owner',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms_accepted' => true,
            'device_name' => 'android-pixel',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.email', 'mobilerenter@uno.test')
            ->assertJsonPath('data.user.role', 'owner')
            ->assertJsonPath('data.user.profile.phone', '081234567890');

        $this->assertNotEmpty($response->json('data.token'));
        $this->assertDatabaseHas('users', ['email' => 'mobilerenter@uno.test', 'role' => 'owner']);
        $this->assertDatabaseHas('user_profiles', ['phone' => '081234567890']);
    }

    public function test_mobile_login_me_switch_mode_and_logout_flow(): void
    {
        $owner = User::create([
            'name' => 'Owner User',
            'email' => 'owner@uno.test',
            'password' => Hash::make('secret1234'),
            'role' => 'owner',
            'status' => 'active',
            'is_verified' => true,
        ]);

        $login = $this->postJson('/api/v1/auth/login', [
            'email' => 'owner@uno.test',
            'password' => 'secret1234',
        ]);

        $login->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.is_verified', true)
            ->assertJsonPath('data.user.ktp_status', 'approved');

        $token = $login->json('data.token');

        $this->withToken($token)
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('data.email', 'owner@uno.test');

        $this->withToken($token)
            ->postJson('/api/v1/switch-mode', ['mode' => 'renter'])
            ->assertOk()
            ->assertJsonPath('data.active_mode', 'renter');

        $this->withToken($token)
            ->postJson('/api/v1/auth/logout')
            ->assertOk();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_suspended_user_cannot_login_on_mobile(): void
    {
        User::create([
            'name' => 'Suspended User',
            'email' => 'suspended@uno.test',
            'password' => Hash::make('secret1234'),
            'role' => 'renter',
            'status' => 'suspended',
        ]);

        $this->postJson('/api/v1/auth/login', [
            'email' => 'suspended@uno.test',
            'password' => 'secret1234',
        ])->assertStatus(403)
            ->assertJsonPath('success', false);
    }

    public function test_explore_items_filters_sorting_item_detail_and_renter_home(): void
    {
        $owner = User::create([
            'name' => 'Gear Owner',
            'email' => 'gearowner@uno.test',
            'password' => Hash::make('secret1234'),
            'role' => 'owner',
            'status' => 'active',
            'is_verified' => true,
        ]);

        UserProfile::create([
            'user_id' => $owner->id,
            'city' => 'Jakarta Selatan',
        ]);

        $renter = User::create([
            'name' => 'Jakarta Renter',
            'email' => 'jakartarenter@uno.test',
            'password' => Hash::make('secret1234'),
            'role' => 'renter',
            'status' => 'active',
        ]);

        UserProfile::create([
            'user_id' => $renter->id,
            'city' => 'Jakarta Selatan',
        ]);

        $electronics = Category::create([
            'name' => 'Electronics',
            'slug' => 'electronics',
            'is_active' => true,
        ]);

        $sports = Category::create([
            'name' => 'Sports',
            'slug' => 'sports',
            'is_active' => true,
        ]);

        $camera = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $electronics->id,
            'title' => 'Sony Alpha A7 Camera',
            'slug' => 'sony-alpha-a7-camera',
            'description' => 'Full frame mirrorless camera.',
            'price_per_day' => 250000,
            'deposit_amount' => 500000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta Selatan',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
            'views_count' => 80,
        ]);

        $bike = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $sports->id,
            'title' => 'Polygon Mountain Bike',
            'slug' => 'polygon-mountain-bike',
            'description' => 'Trail mountain bike.',
            'price_per_day' => 95000,
            'deposit_amount' => 150000,
            'condition' => 'good',
            'location_city' => 'Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 5,
            'views_count' => 20,
        ]);

        $blockedDate = now()->addDays(2)->toDateString();
        ItemAvailability::create([
            'item_id' => $camera->id,
            'date' => $blockedDate,
            'is_available' => false,
            'reason' => 'Maintenance',
        ]);

        $booking = Booking::create([
            'booking_code' => 'UNO-TEST1234',
            'item_id' => $camera->id,
            'renter_id' => $renter->id,
            'owner_id' => $owner->id,
            'start_date' => now()->addDays(4)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'total_days' => 2,
            'price_per_day' => 250000,
            'estimated_total' => 500000,
            'deposit_amount' => 500000,
            'status' => 'approved',
            'owner_deadline_at' => now()->addDay(),
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'item_id' => $camera->id,
            'reviewer_id' => $renter->id,
            'reviewee_id' => $owner->id,
            'rating' => 5,
            'comment' => 'Sharp camera sensor and smooth pickup.',
        ]);

        // Test explore filters + sorting
        $this->getJson('/api/v1/items?category=electronics&min_price=200000&sort=price_low')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.slug', 'sony-alpha-a7-camera');

        $this->getJson('/api/v1/items?sort=price_low')
            ->assertOk()
            ->assertJsonPath('data.0.slug', 'polygon-mountain-bike');

        // Test item detail includes blocked dates and review
        $detail = $this->getJson('/api/v1/items/' . $camera->slug);
        $detail->assertOk()
            ->assertJsonPath('data.item.title', 'Sony Alpha A7 Camera')
            ->assertJsonPath('data.item.owner.reviews_count', 1);

        $unavailable = $detail->json('data.item.unavailable_dates');
        $this->assertContains($blockedDate, $unavailable);
        $this->assertContains(now()->addDays(4)->toDateString(), $unavailable);
        $this->assertContains(now()->addDays(5)->toDateString(), $unavailable);

        // Test authenticated renter home
        $token = $renter->createToken('test-device')->plainTextToken;
        $this->withToken($token)
            ->getJson('/api/v1/renter/home')
            ->assertOk()
            ->assertJsonPath('data.nearby_city', 'Jakarta Selatan')
            ->assertJsonCount(1, 'data.nearby_items')
            ->assertJsonPath('data.featured_items.0.id', $camera->id);
    }
}
