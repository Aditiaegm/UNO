<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Item;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RenterMarketplaceRedesignTest extends TestCase
{
    use RefreshDatabase;

    private function createVerifiedUser(string $role = 'renter', array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => ucfirst($role) . ' Tester',
            'email' => uniqid($role . '_') . '@uno.test',
            'password' => Hash::make('password123'),
            'role' => $role,
            'status' => 'active',
            'is_verified' => true,
            'email_verified_at' => now(),
        ], $overrides));
    }

    public function test_renter_routes_render_marketplace_navbar_and_mobile_dock_without_sidebar(): void
    {
        $category = Category::create(['name' => 'Photography', 'slug' => 'photography', 'is_active' => true]);
        $owner = $this->createVerifiedUser('owner', ['name' => 'Budi Studio']);
        $renter = $this->createVerifiedUser('renter', ['name' => 'Dina Renter']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Sony A6400 Kit Karawang',
            'slug' => 'sony-a6400-kit-karawang',
            'description' => 'Mirrorless camera for weekend shoots.',
            'price_per_day' => 175000,
            'deposit_amount' => 300000,
            'min_rental_days' => 1,
            'max_rental_days' => 14,
            'location_city' => 'Karawang Barat',
            'pickup_location' => 'Jl. Tuparev, Karawang Barat',
            'latitude' => -6.3061,
            'longitude' => 107.3022,
            'condition' => 'like_new',
            'status' => 'available',
        ]);

        foreach ([
            route('renter.dashboard'),
            route('explore'),
            route('maps.index'),
            route('items.show', $item->slug),
            route('renter.bookings.index'),
            route('renter.favorites.index'),
            route('renter.chat.index'),
            route('renter.profile.index'),
            route('renter.reviews.index'),
            route('renter.complaints.index'),
            route('renter.activity.index'),
        ] as $url) {
            $response = $this->actingAs($renter)->get($url);
            $response->assertOk();
            $response->assertSee('id="unoRenterNavbar"', false);
            $response->assertSee('uno-mobile-bottom-nav', false);
            $response->assertDontSee('id="unoSidebar"', false);

            foreach (['Home', 'Explore', 'Maps', 'My Rentals', 'Wishlist', 'Chat', 'Profile'] as $navLabel) {
                $response->assertSee($navLabel);
            }
        }
    }

    public function test_renter_home_and_explore_display_marketplace_discovery_without_admin_tables(): void
    {
        $category = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);
        $owner = $this->createVerifiedUser('owner', ['name' => 'Raka Owner']);
        $renter = $this->createVerifiedUser('renter', ['name' => 'Siti Renter']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'MacBook Air M2 Rental',
            'slug' => 'macbook-air-m2-rental',
            'description' => 'Lightweight productivity laptop.',
            'price_per_day' => 250000,
            'deposit_amount' => 500000,
            'min_rental_days' => 1,
            'max_rental_days' => 30,
            'location_city' => 'Telukjambe Timur',
            'pickup_location' => 'Galuh Mas, Telukjambe Timur',
            'latitude' => -6.3270,
            'longitude' => 107.2916,
            'condition' => 'like_new',
            'status' => 'available',
            'views_count' => 18,
        ]);

        Review::create([
            'booking_id' => Booking::create([
                'booking_code' => 'UNO-TEST-900',
                'item_id' => $item->id,
                'renter_id' => $renter->id,
                'owner_id' => $owner->id,
                'start_date' => now()->subDays(5)->toDateString(),
                'end_date' => now()->subDays(3)->toDateString(),
                'total_days' => 3,
                'price_per_day' => 250000,
                'estimated_total' => 750000,
                'status' => 'completed',
                'owner_deadline_at' => now()->addHours(24),
            ])->id,
            'item_id' => $item->id,
            'reviewer_id' => $renter->id,
            'reviewee_id' => $owner->id,
            'rating' => 5,
            'comment' => 'Battery and screen were spotless.',
        ]);

        $home = $this->actingAs($renter)->get(route('renter.dashboard'));
        $home->assertOk();
        $home->assertSee('Browse by Category');
        $home->assertSee('Ready around Karawang');
        $home->assertSee('Recommended Gear');
        $home->assertSee('Recently Added Items');
        $home->assertSee('Popular Across U.N.O');
        $home->assertSee('MacBook Air M2 Rental');
        $home->assertDontSee('<table', false);

        $explore = $this->actingAs($renter)->get(route('explore', ['sort' => 'highest_rated', 'q' => 'MacBook']));
        $explore->assertOk();
        $explore->assertSee('MacBook Air M2 Rental');
        $explore->assertSee('5.0');
    }

    public function test_my_rentals_wishlist_and_profile_preserve_full_workflows(): void
    {
        Storage::fake('local');

        $category = Category::create(['name' => 'Tools', 'slug' => 'tools', 'is_active' => true]);
        $owner = $this->createVerifiedUser('owner', ['name' => 'Hendra Tools']);
        $renter = $this->createVerifiedUser('renter', ['name' => 'Andi Renter']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Bosch Cordless Drill 18V',
            'slug' => 'bosch-cordless-drill-18v',
            'description' => 'Compact cordless hammer drill.',
            'price_per_day' => 85000,
            'deposit_amount' => 100000,
            'min_rental_days' => 1,
            'max_rental_days' => 10,
            'location_city' => 'Klari',
            'pickup_location' => 'Klari Hub, Karawang',
            'latitude' => -6.3452,
            'longitude' => 107.3514,
            'condition' => 'good',
            'status' => 'available',
        ]);

        $pendingBooking = Booking::create([
            'booking_code' => 'UNO-CARD-101',
            'item_id' => $item->id,
            'renter_id' => $renter->id,
            'owner_id' => $owner->id,
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'total_days' => 2,
            'price_per_day' => 85000,
            'estimated_total' => 170000,
            'status' => 'pending',
            'owner_deadline_at' => now()->addHours(24),
        ]);

        $completedBooking = Booking::create([
            'booking_code' => 'UNO-CARD-102',
            'item_id' => $item->id,
            'renter_id' => $renter->id,
            'owner_id' => $owner->id,
            'start_date' => now()->subDays(4)->toDateString(),
            'end_date' => now()->subDays(2)->toDateString(),
            'total_days' => 3,
            'price_per_day' => 85000,
            'estimated_total' => 255000,
            'status' => 'completed',
            'owner_deadline_at' => now()->addHours(24),
        ]);

        Favorite::create(['user_id' => $renter->id, 'item_id' => $item->id]);

        $rentals = $this->actingAs($renter)->get(route('renter.bookings.index'));
        $rentals->assertOk();
        $rentals->assertSee('uno-rental-card', false);
        $rentals->assertSee('UNO-CARD-101');
        $rentals->assertSee('UNO-CARD-102');
        $rentals->assertDontSee('<table', false);

        $filteredRentals = $this->actingAs($renter)->get(route('renter.bookings.index', ['status' => 'completed']));
        $filteredRentals->assertOk();
        $filteredRentals->assertSee('UNO-CARD-102');
        $filteredRentals->assertDontSee('UNO-CARD-101');

        $this->actingAs($renter)
            ->post(route('renter.bookings.payment-proof', $pendingBooking), [
                'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
                'payment_proof_notes' => 'Transfer ref 9912',
            ])
            ->assertRedirect();

        $this->assertNotNull($pendingBooking->fresh()->payment_proof_path);

        $wishlist = $this->actingAs($renter)->get(route('renter.favorites.index'));
        $wishlist->assertOk();
        $wishlist->assertSee('My Wishlist');
        $wishlist->assertSee('Bosch Cordless Drill 18V');

        $profile = $this->actingAs($renter)->get(route('renter.profile.index'));
        $profile->assertOk();
        $profile->assertSee('Personal &amp; Contact Information', false);
        $profile->assertSee('KTP Identity Verification');
        $profile->assertSee('Rental History');
        $profile->assertSee('Bosch Cordless Drill 18V');

        $this->actingAs($renter)->put(route('renter.profile.update'), [
            'name' => 'Andi Updated',
            'phone' => '081234567890',
            'city' => 'Karawang Barat',
            'address' => 'Alun-Alun Karawang',
        ])->assertRedirect();

        $this->assertSame('Andi Updated', $renter->fresh()->name);
    }

    public function test_owner_and_admin_dashboards_strictly_preserve_sidebar_management_ui(): void
    {
        $owner = $this->createVerifiedUser('owner', ['name' => 'Mira Owner']);
        $admin = $this->createVerifiedUser('admin', ['name' => 'Admin U.N.O']);

        foreach ([
            route('owner.dashboard'),
            route('owner.items.index'),
            route('owner.bookings.index'),
        ] as $ownerUrl) {
            $ownerResp = $this->actingAs($owner)->withSession(['active_mode' => 'owner'])->get($ownerUrl);
            $ownerResp->assertOk();
            $ownerResp->assertSee('id="unoSidebar"', false);
            $ownerResp->assertDontSee('id="unoRenterNavbar"', false);
        }

        // Switching Owner -> Renter Mode activates marketplace UI without touching Owner dashboard
        $this->actingAs($owner)
            ->withSession(['active_mode' => 'owner'])
            ->post(route('switch-mode'), ['mode' => 'renter'])
            ->assertRedirect(route('renter.dashboard'));

        $this->actingAs($owner)
            ->withSession(['active_mode' => 'renter'])
            ->get(route('renter.dashboard'))
            ->assertOk()
            ->assertSee('id="unoRenterNavbar"', false)
            ->assertDontSee('id="unoSidebar"', false);

        foreach ([
            route('admin.dashboard'),
            route('admin.users.index'),
            route('admin.categories.index'),
        ] as $adminUrl) {
            $adminResp = $this->actingAs($admin)->get($adminUrl);
            $adminResp->assertOk();
            $adminResp->assertSee('id="unoSidebar"', false);
            $adminResp->assertDontSee('id="unoRenterNavbar"', false);
        }
    }
}
