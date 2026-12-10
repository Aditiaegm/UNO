<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Category;
use App\Models\Complaint;
use App\Models\ComplaintAttachment;
use App\Models\Conversation;
use App\Models\Item;
use App\Models\ItemPhoto;
use App\Models\Message;
use App\Models\OwnerApplication;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UnoMarketplaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/explore')->assertStatus(200);
        $this->get('/about')->assertStatus(200);
        $this->get('/login')->assertStatus(200);
        $this->get('/register')->assertStatus(200);
    }

    public function test_admin_cannot_be_registered_publicly(): void
    {
        $response = $this->post('/register', [
            'name' => 'Fake Admin',
            'email' => 'fakeadmin@uno.test',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms_accepted' => '1',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'fakeadmin@uno.test']);
    }

    public function test_role_middleware_and_dual_role_switch_mode(): void
    {
        $owner = User::create([
            'name' => 'Owner Test',
            'email' => 'owner@test.local',
            'password' => Hash::make('password123'),
            'role' => 'owner',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $owner->id, 'role' => 'renter']);
        UserRole::create(['user_id' => $owner->id, 'role' => 'owner']);

        $renter = User::create([
            'name' => 'Renter Test',
            'email' => 'renter@test.local',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);

        $this->actingAs($owner)->get('/owner/dashboard')->assertStatus(200);
        $this->actingAs($owner)->get('/owner/items')->assertStatus(200);
        $this->actingAs($owner)->get('/owner/items/create')->assertStatus(200);
        $this->actingAs($owner)->get('/owner/bookings')->assertStatus(200);
        $this->actingAs($owner)->get('/renter/dashboard')->assertStatus(200);
        $this->actingAs($owner)->get('/admin/dashboard')->assertStatus(403);

        $this->actingAs($owner)->post('/switch-mode', ['mode' => 'renter'])->assertRedirect('/renter/dashboard');
        $this->actingAs($owner)->post('/switch-mode', ['mode' => 'owner'])->assertRedirect('/owner/dashboard');

        $this->actingAs($renter)->get('/renter/dashboard')->assertStatus(200);
        $this->actingAs($renter)->get('/owner/dashboard')->assertStatus(403);
        $this->actingAs($renter)->post('/switch-mode', ['mode' => 'owner'])->assertStatus(403);
        $this->actingAs($renter)->get('/admin/dashboard')->assertStatus(403);
    }

    public function test_owner_application_approval_grants_dual_role_and_retains_renter_access(): void
    {
        Storage::fake('local');

        $admin = User::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $admin->id, 'role' => 'admin']);

        $renter = User::create([
            'name' => 'Applicant Renter',
            'email' => 'applicant@test.local',
            'password' => Hash::make('password123'),
            'role' => 'renter',
            'status' => 'active',
        ]);
        UserRole::create(['user_id' => $renter->id, 'role' => 'renter']);

        $this->actingAs($renter)->post('/become-owner', [
            'business_name' => 'Test Gear Rental',
            'description' => 'Cameras and lenses',
            'phone' => '081234567890',
            'address' => 'Jakarta Selatan',
            'ktp_number' => '3171000000000099',
            'ktp_photo' => UploadedFile::fake()->image('ktp.jpg'),
            'terms_accepted' => '1',
            'action' => 'submit',
        ])->assertRedirect();

        $app = OwnerApplication::firstOrFail();
        $this->assertEquals('pending', $app->status);

        $this->actingAs($admin)->post("/admin/owner-applications/{$app->id}/approve")->assertRedirect();

        $this->assertTrue($renter->fresh()->isOwner());
        $this->assertTrue($renter->fresh()->isRenter());
        $this->actingAs($renter)->get('/owner/dashboard')->assertStatus(200);
        $this->actingAs($renter)->get('/renter/dashboard')->assertStatus(200);
    }

    public function test_booking_flow_overlap_prevention_and_owner_approval(): void
    {
        $category = Category::create(['name' => 'Cameras', 'slug' => 'cameras', 'is_active' => true]);
        $owner = User::create(['name' => 'Owner Cam', 'email' => 'ownercam@test.local', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $renter = User::create(['name' => 'Renter Cam', 'email' => 'rentercam@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Sony A7 III',
            'slug' => 'sony-a7-iii',
            'description' => 'Full frame mirrorless camera.',
            'price_per_day' => 250000,
            'deposit_amount' => 500000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
        ]);

        $start = now()->addDays(1)->toDateString();
        $end = now()->addDays(3)->toDateString();

        $this->actingAs($renter)->post("/items/{$item->id}/booking", [
            'start_date' => $start,
            'end_date' => $end,
            'terms_accepted' => '1',
        ])->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertEquals(3, $booking->total_days);
        $this->assertEquals(750000, (float) $booking->estimated_total);
        $this->assertEquals('pending', $booking->status);

        $this->actingAs($owner)->post("/owner/bookings/{$booking->id}/approve")->assertRedirect();
        $this->assertEquals('approved', $booking->fresh()->status);

        // Overlapping approved booking must be blocked
        $this->actingAs($renter)->post("/items/{$item->id}/booking", [
            'start_date' => $start,
            'end_date' => $end,
            'terms_accepted' => '1',
        ])->assertSessionHas('error');
        $this->assertEquals(1, Booking::count());
    }

    public function test_owner_image_update_and_favorites_sync(): void
    {
        Storage::fake('public');

        $category = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);
        $owner = User::create(['name' => 'Owner IMG', 'email' => 'ownerimg@test.local', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $renter = User::create(['name' => 'Renter FAV', 'email' => 'renterfav@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Canon EOS M50',
            'slug' => 'canon-eos-m50',
            'description' => 'Camera body.',
            'price_per_day' => 150000,
            'deposit_amount' => 300000,
            'condition' => 'good',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
        ]);

        $oldPhoto = ItemPhoto::create(['item_id' => $item->id, 'photo_path' => 'items/old.svg', 'is_primary' => true, 'sort_order' => 0]);

        $this->actingAs($owner)->put("/owner/items/{$item->id}", [
            'category_id' => $category->id,
            'title' => 'Canon EOS M50',
            'description' => 'Updated description.',
            'price_per_day' => 150000,
            'deposit_amount' => 300000,
            'condition' => 'good',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
            'photos' => [UploadedFile::fake()->image('real-canon.jpg')],
        ])->assertRedirect('/owner/items');

        $this->assertFalse((bool) $oldPhoto->fresh()->is_primary);
        $this->assertNotEquals('items/old.svg', $item->fresh()->primaryPhoto->photo_path);

        // AJAX Favorite toggle
        $this->actingAs($renter)->postJson("/renter/favorites/{$item->id}/toggle")
            ->assertOk()
            ->assertJson(['favorited' => true]);

        $this->actingAs($renter)->postJson("/renter/favorites/{$item->id}/toggle")
            ->assertOk()
            ->assertJson(['favorited' => false]);
    }

    public function test_complaint_evidence_private_access_control_and_admin_pages(): void
    {
        Storage::fake('local');

        $admin = User::create(['name' => 'Admin Sec', 'email' => 'adminsec@test.local', 'password' => Hash::make('password123'), 'role' => 'admin', 'status' => 'active']);
        $reporter = User::create(['name' => 'Renter Rep', 'email' => 'reporter@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        $intruder = User::create(['name' => 'Intruder', 'email' => 'intruder@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);

        $this->actingAs($reporter)->post('/renter/complaints', [
            'subject' => 'Damaged strap',
            'description' => 'Strap arrived torn.',
            'attachments' => [UploadedFile::fake()->image('evidence.png')],
        ])->assertRedirect();

        $attachment = ComplaintAttachment::firstOrFail();

        $this->actingAs($admin)->get("/complaints/attachments/{$attachment->id}/view")->assertStatus(200);
        $this->actingAs($reporter)->get("/complaints/attachments/{$attachment->id}/view")->assertStatus(200);
        $this->actingAs($intruder)->get("/complaints/attachments/{$attachment->id}/view")->assertStatus(403);

        // Verify all 7 Admin console pages render cleanly and legacy URLs redirect to /admin/dashboard
        foreach (['dashboard', 'users', 'verifications', 'complaints', 'reviews', 'logs', 'settings'] as $page) {
            $this->actingAs($admin)->get("/admin/{$page}")->assertStatus(200);
        }
        $this->actingAs($admin)->get('/admin/items')->assertRedirect('/admin/dashboard');
        $this->actingAs($admin)->get('/admin/bookings')->assertRedirect('/admin/dashboard');
        $this->actingAs($admin)->get('/admin/damage-reports')->assertRedirect('/admin/dashboard');

        // Verify notifications inbox renders for renter and admin
        $this->actingAs($reporter)->get('/notifications')->assertStatus(200);
        $this->actingAs($admin)->get('/notifications')->assertStatus(200);

        // Custom 404 page renders with U.N.O design
        $this->get('/non-existent-uno-page')
            ->assertStatus(404)
            ->assertSee('Page Not Found')
            ->assertSee('Explore Marketplace');

        // Admin internal notes must NOT be exposed to Renter
        $complaint = Complaint::firstOrFail();
        $this->actingAs($admin)->post("/admin/complaints/{$complaint->id}/resolve", [
            'status' => 'under_review',
            'internal_notes' => 'CONFIDENTIAL ADMIN NOTE XYZ',
            'resolution_notes' => 'Investigating report.',
        ])->assertRedirect();

        $this->actingAs($admin)->get("/admin/complaints/{$complaint->id}")
            ->assertStatus(200)
            ->assertSee('CONFIDENTIAL ADMIN NOTE XYZ');

        $this->actingAs($reporter)->get('/renter/complaints')
            ->assertStatus(200)
            ->assertDontSee('CONFIDENTIAL ADMIN NOTE XYZ');
    }

    public function test_chat_owner_requires_auth_reuses_conversation_and_enforces_participants(): void
    {
        $category = Category::create(['name' => 'Photography', 'slug' => 'photography', 'is_active' => true]);
        $owner = User::create(['name' => 'Owner Chat', 'email' => 'ownerchat@test.local', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $renter = User::create(['name' => 'Renter Chat', 'email' => 'renterchat@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        $intruder = User::create(['name' => 'Other User', 'email' => 'otherchat@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);

        $item = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $category->id,
            'title' => 'Sony A6400',
            'slug' => 'sony-a6400',
            'description' => 'Mirrorless camera.',
            'price_per_day' => 200000,
            'deposit_amount' => 400000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
        ]);

        // Unauthenticated user must be redirected to login
        $this->get("/items/{$item->id}/chat")->assertRedirect('/login');

        // Item detail renders Rent Now -> Chat Owner -> Add to Favorites in order
        $detailHtml = $this->actingAs($renter)->get("/items/{$item->slug}")->assertStatus(200)->getContent();
        $rentPos = strpos($detailHtml, 'Rent Now');
        $chatPos = strpos($detailHtml, 'Chat Owner');
        $favPos = strpos($detailHtml, 'Add to Favorites');
        $this->assertTrue($rentPos !== false && $chatPos !== false && $favPos !== false);
        $this->assertTrue($rentPos < $chatPos && $chatPos < $favPos);

        // First click creates conversation
        $this->actingAs($renter)->get("/items/{$item->id}/chat")->assertRedirect();
        $conversation = Conversation::firstOrFail();
        $this->assertEquals($item->id, $conversation->item_id);
        $this->assertEquals($renter->id, $conversation->renter_id);
        $this->assertEquals($owner->id, $conversation->owner_id);

        // Second click reuses the same conversation
        $this->actingAs($renter)->get("/items/{$item->id}/chat")
            ->assertRedirect("/messages/{$conversation->id}");
        $this->assertEquals(1, Conversation::count());

        // Chat header shows item name and price; unread badge appears until opened; image attachments stay private
        Storage::fake('local');
        $this->actingAs($renter)->post("/messages/{$conversation->id}", [
            'body' => 'Is this available tomorrow?',
            'attachment' => UploadedFile::fake()->image('condition-check.png'),
        ])->assertRedirect("/messages/{$conversation->id}");

        $this->actingAs($owner)->get('/messages')
            ->assertStatus(200)
            ->assertSee('1 unread');

        $chatMessage = Message::latest('id')->firstOrFail();
        $this->assertNotNull($chatMessage->attachment_path);

        $this->actingAs($owner)->get("/messages/{$conversation->id}")
            ->assertStatus(200)
            ->assertSee('Sony A6400')
            ->assertSee('200.000')
            ->assertSee('Is this available tomorrow?');

        $this->actingAs($owner)->get("/messages/attachment/{$chatMessage->id}")->assertStatus(200);
        $this->actingAs($renter)->get("/messages/attachment/{$chatMessage->id}")->assertStatus(200);
        $this->actingAs($intruder)->get("/messages/attachment/{$chatMessage->id}")->assertStatus(403);

        // Unrelated user cannot view or post in this conversation
        $this->actingAs($intruder)->get("/messages/{$conversation->id}")->assertStatus(403);
        $this->actingAs($intruder)->post("/messages/{$conversation->id}", ['body' => 'Snooping'])->assertStatus(403);

        // Renter Explore navigation, Highest Rated sorting, /items/{id}, and /renter/chat
        $this->actingAs($renter)->get('/explore?sort=highest_rated')
            ->assertStatus(200)
            ->assertSee('My Bookings')
            ->assertSee('Sony A6400');

        $this->actingAs($renter)->get("/items/{$item->id}")
            ->assertStatus(200)
            ->assertSee('My Bookings')
            ->assertSee('Chat Owner');

        $this->actingAs($renter)->get('/renter/chat')
            ->assertStatus(200)
            ->assertSee('Sony A6400');
    }

    public function test_curated_product_photos_fallback_preserves_owner_uploads(): void
    {
        $owner = User::create(['name' => 'Owner Media', 'email' => 'ownermedia@test.local', 'password' => Hash::make('password123'), 'role' => 'owner', 'status' => 'active']);
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics', 'is_active' => true]);
        $sports = Category::create(['name' => 'Sports & Outdoor', 'slug' => 'sports-outdoor', 'is_active' => true]);
        $tools = Category::create(['name' => 'Tools & Equipment', 'slug' => 'tools-equipment', 'is_active' => true]);
        $lifestyle = Category::create(['name' => 'Lifestyle', 'slug' => 'lifestyle', 'is_active' => true]);
        $photoCat = Category::create(['name' => 'Photography', 'slug' => 'photography', 'is_active' => true]);

        $noPhotoItem = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $sports->id,
            'title' => 'Polygon Mountain Bike',
            'slug' => 'polygon-mountain-bike',
            'description' => 'Trail ready bike.',
            'price_per_day' => 120000,
            'deposit_amount' => 250000,
            'condition' => 'good',
            'location_city' => 'Bandung',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 7,
        ]);

        $uploadedItem = Item::create([
            'owner_id' => $owner->id,
            'category_id' => $electronics->id,
            'title' => 'MacBook Pro M3',
            'slug' => 'macbook-pro-m3',
            'description' => 'Owner uploaded photo item.',
            'price_per_day' => 300000,
            'deposit_amount' => 1000000,
            'condition' => 'like_new',
            'location_city' => 'Jakarta',
            'status' => 'available',
            'min_rental_days' => 1,
            'max_rental_days' => 14,
        ]);

        ItemPhoto::create([
            'item_id' => $uploadedItem->id,
            'photo_path' => 'items/owner-custom-macbook.jpg',
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        // Unuploaded item uses curated asset and file exists on disk
        $this->assertStringContainsString('/images/products/mountain-bike.jpg', $noPhotoItem->displayImageUrl());
        foreach ([
            'camera.jpg', 'mountain-bike.jpg', 'laptop.jpg', 'cordless-drill.jpg',
            'camping-tent.jpg', 'projector.jpg', 'game-console.jpg', 'headphones.jpg',
            'suitcase.jpg', 'portable-speaker.jpg', 'camping-table-set.jpg', 'action-camera.jpg',
        ] as $filename) {
            $this->assertFileExists(public_path('images/products/' . $filename));
        }

        // Uploaded item preserves Owner upload
        $uploadedItem->load('primaryPhoto', 'photos');
        $this->assertStringContainsString('/storage/items/owner-custom-macbook.jpg', $uploadedItem->displayImageUrl());

        // Landing page renders category product photography
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('images/products/camera.jpg')
            ->assertSee('images/products/laptop.jpg')
            ->assertSee('images/products/mountain-bike.jpg')
            ->assertSee('images/products/cordless-drill.jpg')
            ->assertSee('images/products/camping-tent.jpg')
            ->assertSee('images/products/action-camera.jpg');

        // Explore & Item detail render fallback photo cleanly
        $this->get('/explore')->assertStatus(200)->assertSee('images/products/mountain-bike.jpg');
        $this->get('/items/polygon-mountain-bike')->assertStatus(200)->assertSee('images/products/mountain-bike.jpg');

        // Soft-deleting a booked item must not crash Owner/Renter booking pages
        $renter = User::create(['name' => 'Renter Soft', 'email' => 'rentersoft@test.local', 'password' => Hash::make('password123'), 'role' => 'renter', 'status' => 'active']);
        Booking::create([
            'booking_code' => 'UNO-SOFT-1',
            'item_id' => $noPhotoItem->id,
            'renter_id' => $renter->id,
            'owner_id' => $owner->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(2)->toDateString(),
            'total_days' => 2,
            'price_per_day' => 120000,
            'estimated_total' => 240000,
            'deposit_amount' => 250000,
            'status' => 'pending',
            'owner_deadline_at' => now()->addDay(),
        ]);
        $noPhotoItem->delete();

        $this->actingAs($owner)->get('/owner/dashboard')->assertStatus(200);
        $this->actingAs($owner)->get('/owner/bookings')->assertStatus(200)->assertSee('Polygon Mountain Bike');
        $this->actingAs($renter)->get('/renter/dashboard')->assertStatus(200);
        $this->actingAs($renter)->get('/renter/bookings')->assertStatus(200)->assertSee('Polygon Mountain Bike');
    }
}
