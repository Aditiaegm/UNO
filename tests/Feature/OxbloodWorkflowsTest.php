<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OxbloodWorkflowsTest extends TestCase
{
    use RefreshDatabase;

    public function test_oxblood_public_pages_render_without_legacy_yellow_tokens(): void
    {
        foreach (['/', '/explore', '/about', '/login', '/register', '/forgot-password'] as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $body = $res->getContent();
            $this->assertStringNotContainsString('#F5E642', $body);
            $this->assertStringNotContainsString('#FBF7C4', $body);
            $this->assertStringNotContainsString('#477BFF', $body);
        }

        $renter = User::create([
            'name' => 'Maps Viewer',
            'email' => 'mapsviewer@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);

        $this->actingAs($renter)->get('/maps')
            ->assertStatus(200)
            ->assertDontSee('#F5E642')
            ->assertDontSee('#FBF7C4');

        $this->get('/non-existent-route-xyz')
            ->assertStatus(404)
            ->assertDontSee('#F5E642');
    }

    public function test_endless_loop_brand_logo_svg_and_favicon_rendered_across_pages(): void
    {
        foreach ([
            'public/favicon.ico',
            'public/images/brand/uno-symbol.svg',
            'public/images/brand/uno-symbol-badge.svg',
            'public/images/brand/uno-primary.svg',
            'public/images/brand/uno-horizontal.svg',
        ] as $asset) {
            $this->assertFileExists(base_path($asset));
        }

        foreach (['/', '/explore', '/about', '/login', '/register', '/forgot-password'] as $uri) {
            $res = $this->get($uri);
            $res->assertStatus(200);
            $res->assertSee('aria-label="U.N.O Use Not Own"', false);
            $res->assertSee('images/brand/uno-symbol-badge.svg', false);
            $res->assertDontSee('uno-brand-badge', false);
        }

        $owner = User::create([
            'name' => 'Brand Owner',
            'email' => 'brandowner@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $owner->id, 'role' => 'owner']);
        UserRole::create(['user_id' => $owner->id, 'role' => 'renter']);

        $admin = User::create([
            'name' => 'Brand Admin',
            'email' => 'brandadmin@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        foreach (['/owner/dashboard', '/renter/dashboard', '/maps'] as $uri) {
            $this->actingAs($owner)->get($uri)
                ->assertStatus(200)
                ->assertSee('aria-label="U.N.O Use Not Own"', false)
                ->assertSee('images/brand/uno-symbol-badge.svg', false)
                ->assertDontSee('uno-brand-badge', false);
        }

        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee('aria-label="U.N.O Use Not Own"', false)
            ->assertDontSee('uno-brand-badge', false);
    }

    public function test_email_verification_screen_and_confirmation_flow(): void
    {
        $user = User::create([
            'name' => 'Unverified Email Renter',
            'email' => 'unverified@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
            'email_verified_at' => null,
        ]);
        UserRole::create(['user_id' => $user->id, 'role' => 'renter']);

        $this->get('/email/verify')->assertRedirect('/login');

        $this->actingAs($user)
            ->get('/email/verify')
            ->assertStatus(200)
            ->assertSee('Verify Your Email');

        $this->actingAs($user)
            ->post('/email/verification-notification')
            ->assertRedirect();

        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_admin_categories_crud_and_role_protection(): void
    {
        $admin = User::create([
            'name' => 'Admin Cat',
            'email' => 'admincat@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        $renter = User::create([
            'name' => 'Renter Cat',
            'email' => 'rentercat@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);

        $this->actingAs($renter)->get('/admin/categories')->assertStatus(403);
        $this->actingAs($admin)->get('/admin/categories')->assertStatus(200);

        $this->actingAs($admin)->post('/admin/categories', [
            'name' => 'Audio Studio',
            'description' => 'Microphones and audio mixers',
            'icon' => 'headphones',
            'is_active' => '1',
        ])->assertRedirect();

        $category = Category::where('name', 'Audio Studio')->firstOrFail();

        $this->actingAs($admin)->put("/admin/categories/{$category->id}", [
            'name' => 'Pro Audio Studio',
            'description' => 'Updated audio rental category',
            'is_active' => '0',
        ])->assertRedirect();

        $this->assertFalse((bool) $category->fresh()->is_active);
        $this->assertEquals('Pro Audio Studio', $category->fresh()->name);

        // Guard category deletion if an item exists
        $owner = User::create([
            'name' => 'Owner Audio',
            'email' => 'owneraudio@uno.test',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
        ]);
        Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Shure SM7B',
            'slug' => 'shure-sm7b',
            'description' => 'Broadcast dynamic mic',
            'price_per_day' => 95000,
            'condition' => 'like_new',
            'location_city' => 'Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
        ]);

        $this->actingAs($admin)->delete("/admin/categories/{$category->id}")->assertSessionHas('error');
        $this->assertDatabaseHas('categories', ['id' => $category->id]);

        $emptyCategory = Category::create(['name' => 'Temp Category', 'slug' => 'temp-category', 'is_active' => true]);
        $this->actingAs($admin)->delete("/admin/categories/{$emptyCategory->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('categories', ['id' => $emptyCategory->id]);
    }

    public function test_payment_proof_condition_evidence_and_private_streaming_access_control(): void
    {
        Storage::fake('local');

        $admin = User::create(['name' => 'Admin Evid', 'email' => 'adminevid@uno.test', 'password' => Hash::make('password123'), 'role' => 'admin', 'status' => 'active']);
        $owner = User::create(['name' => 'Owner Evid', 'email' => 'ownerevid@uno.test', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $renter = User::create(['name' => 'Renter Evid', 'email' => 'renterevid@uno.test', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        $outsider = User::create(['name' => 'Outsider Evid', 'email' => 'outsiderevid@uno.test', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        UserRole::create(['user_id' => $owner->id, 'role' => 'owner']);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);
        UserRole::create(['user_id' => $outsider->id, 'role' => 'renter']);

        $category = Category::create(['name' => 'Cameras', 'slug' => 'cameras-evid', 'is_active' => true]);
        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Fujifilm X-T5',
            'slug' => 'fujifilm-xt5',
            'description' => 'Mirrorless camera kit',
            'price_per_day' => 220000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
        ]);

        $this->actingAs($renter)->post("/items/{$item->id}/booking", [
            'start_date' => now()->addDays(2)->toDateString(),
            'end_date' => now()->addDays(4)->toDateString(),
            'terms_accepted' => '1',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();

        // Unrelated user cannot upload payment proof
        $this->actingAs($outsider)->post("/renter/bookings/{$booking->id}/payment-proof", [
            'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
        ])->assertStatus(403);

        // Renter uploads payment proof cleanly
        $this->actingAs($renter)->post("/renter/bookings/{$booking->id}/payment-proof", [
            'payment_proof' => UploadedFile::fake()->image('receipt.jpg'),
            'payment_proof_notes' => 'Transfer ref #9921',
        ])->assertSessionHas('success');

        $booking->refresh();
        $this->assertNotNull($booking->payment_proof_path);
        Storage::disk('local')->assertExists($booking->payment_proof_path);

        // Owner verifies payment proof
        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/verify-payment")
            ->assertSessionHas('success');
        $this->assertNotNull($booking->fresh()->payment_verified_at);

        // Owner uploads before and after condition photos
        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/condition-evidence", [
            'stage' => 'before',
            'photo' => UploadedFile::fake()->image('before.jpg'),
            'notes' => 'Sensor and strap inspected',
        ])->assertSessionHas('success');

        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/condition-evidence", [
            'stage' => 'after',
            'photo' => UploadedFile::fake()->image('after.jpg'),
            'notes' => 'Returned cleanly',
        ])->assertSessionHas('success');

        $booking->refresh();
        Storage::disk('local')->assertExists($booking->before_condition_photo_path);
        Storage::disk('local')->assertExists($booking->after_condition_photo_path);

        // Authorized streaming works for Renter, Owner, and Admin; outsider blocked with 403
        foreach (['payment', 'before', 'after'] as $type) {
            $this->actingAs($renter)->get("/bookings/{$booking->id}/media/{$type}")->assertStatus(200);
            $this->actingAs($owner)->get("/bookings/{$booking->id}/media/{$type}")->assertStatus(200);
            $this->actingAs($admin)->get("/bookings/{$booking->id}/media/{$type}")->assertStatus(200);
            $this->actingAs($outsider)->get("/bookings/{$booking->id}/media/{$type}")->assertStatus(403);
        }
    }

    public function test_owner_items_and_bookings_monitoring_filters(): void
    {
        $owner = User::create(['name' => 'Owner Filter', 'email' => 'ownerfilter@uno.test', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $renter = User::create(['name' => 'Renter Filter', 'email' => 'renterfilter@uno.test', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        UserRole::create(['user_id' => $owner->id, 'role' => 'owner']);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);

        $category = Category::create(['name' => 'Outdoor', 'slug' => 'outdoor-filter', 'is_active' => true]);
        $activeItem = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Eiger Tent 4P',
            'slug' => 'eiger-tent-4p',
            'description' => 'Waterproof tent',
            'price_per_day' => 85000,
            'condition' => 'good',
            'location_city' => 'Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 10,
        ]);

        $archivedItem = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Old Coleman Stove',
            'slug' => 'old-coleman-stove',
            'description' => 'Archived camping stove',
            'price_per_day' => 45000,
            'condition' => 'fair',
            'location_city' => 'Bandung',
            'status' => 'unavailable',
            'min_rental_days' => 1,
            'max_rental_days' => 5,
        ]);
        $archivedItem->delete();

        $this->actingAs($owner)
            ->get('/owner/items?status=available&q=Eiger')
            ->assertStatus(200)
            ->assertSee('Eiger Tent 4P')
            ->assertDontSee('Old Coleman Stove');

        $this->actingAs($owner)
            ->get('/owner/items?status=archived')
            ->assertStatus(200)
            ->assertSee('Old Coleman Stove');

        $this->actingAs($owner)
            ->get('/owner/bookings?status=pending')
            ->assertStatus(200);
    }
}
