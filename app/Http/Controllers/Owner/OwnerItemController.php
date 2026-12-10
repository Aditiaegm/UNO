<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Item;
use App\Models\ItemAvailability;
use App\Models\ItemPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OwnerItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = Item::with(['category', 'primaryPhoto'])
            ->where('owner_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('owner.items.index', compact('items'));
    }

    public function create(): View
    {
        $categories = Category::where('is_active', true)->get();

        return view('owner.items.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:1000'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'in:new,like_new,good,fair'],
            'location_city' => ['required', 'string', 'max:100'],
            'location_address' => ['nullable', 'string'],
            'min_rental_days' => ['required', 'integer', 'min:1'],
            'max_rental_days' => ['required', 'integer', 'gte:min_rental_days'],
            'rules' => ['nullable', 'string'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        DB::transaction(function () use ($request, $validated) {
            $item = Item::create([
                'owner_id' => $request->user()->id,
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => Str::slug($validated['title']) . '-' . Str::random(6),
                'description' => $validated['description'],
                'price_per_day' => $validated['price_per_day'],
                'deposit_amount' => $validated['deposit_amount'] ?? 0,
                'condition' => $validated['condition'],
                'location_city' => $validated['location_city'],
                'location_address' => $validated['location_address'] ?? null,
                'status' => 'available',
                'min_rental_days' => $validated['min_rental_days'],
                'max_rental_days' => $validated['max_rental_days'],
                'rules' => $validated['rules'] ?? null,
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $index => $photo) {
                    $path = $photo->store('items', 'public');
                    ItemPhoto::create([
                        'item_id' => $item->id,
                        'photo_path' => $path,
                        'is_primary' => $index === 0,
                        'sort_order' => $index,
                    ]);
                }
            }

            ActivityLog::create([
                'user_id' => $request->user()->id,
                'action' => 'item.created',
                'subject_type' => Item::class,
                'subject_id' => $item->id,
                'description' => 'Created item: ' . $item->title,
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('owner.items.index')->with('success', 'Item listed successfully!');
    }

    public function edit(Request $request, Item $item): View
    {
        abort_if($item->owner_id !== $request->user()->id, 403);

        $categories = Category::where('is_active', true)->get();
        $blockedDates = $item->availabilities()->where('is_available', false)->orderBy('date')->get();

        return view('owner.items.edit', compact('item', 'categories', 'blockedDates'));
    }

    public function update(Request $request, Item $item): RedirectResponse
    {
        abort_if($item->owner_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price_per_day' => ['required', 'numeric', 'min:1000'],
            'deposit_amount' => ['nullable', 'numeric', 'min:0'],
            'condition' => ['required', 'in:new,like_new,good,fair'],
            'location_city' => ['required', 'string', 'max:100'],
            'location_address' => ['nullable', 'string'],
            'status' => ['required', 'in:available,unavailable'],
            'min_rental_days' => ['required', 'integer', 'min:1'],
            'max_rental_days' => ['required', 'integer', 'gte:min_rental_days'],
            'rules' => ['nullable', 'string'],
            'photos.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $item->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'price_per_day' => $validated['price_per_day'],
            'deposit_amount' => $validated['deposit_amount'] ?? 0,
            'condition' => $validated['condition'],
            'location_city' => $validated['location_city'],
            'location_address' => $validated['location_address'] ?? null,
            'status' => $validated['status'],
            'min_rental_days' => $validated['min_rental_days'],
            'max_rental_days' => $validated['max_rental_days'],
            'rules' => $validated['rules'] ?? null,
        ]);

        if ($request->filled('delete_photos')) {
            $photosToDelete = $item->photos()->whereIn('id', $request->input('delete_photos'))->get();
            foreach ($photosToDelete as $oldPhoto) {
                Storage::disk('public')->delete($oldPhoto->photo_path);
                $oldPhoto->delete();
            }
        }

        if ($request->hasFile('photos')) {
            // Demote existing primary photo so the newly uploaded photo becomes the primary Marketplace photo
            $item->photos()->update(['is_primary' => false]);
            $nextOrder = (int) $item->photos()->max('sort_order') + 1;

            foreach ($request->file('photos') as $index => $photo) {
                $path = $photo->store('items', 'public');
                ItemPhoto::create([
                    'item_id' => $item->id,
                    'photo_path' => $path,
                    'is_primary' => $index === 0,
                    'sort_order' => $nextOrder + $index,
                ]);
            }
        } elseif (! $item->photos()->where('is_primary', true)->exists()) {
            $firstRemaining = $item->photos()->first();
            if ($firstRemaining) {
                $firstRemaining->update(['is_primary' => true]);
            }
        }

        $item->touch();

        return redirect()->route('owner.items.index')->with('success', 'Item updated successfully.');
    }

    public function destroy(Request $request, Item $item): RedirectResponse
    {
        abort_if($item->owner_id !== $request->user()->id, 403);

        $item->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'item.deleted',
            'subject_type' => Item::class,
            'subject_id' => $item->id,
            'description' => 'Archived item: ' . $item->title,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('owner.items.index')->with('success', 'Item removed from active listings.');
    }

    public function blockDate(Request $request, Item $item): RedirectResponse
    {
        abort_if($item->owner_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        ItemAvailability::updateOrCreate(
            ['item_id' => $item->id, 'date' => $validated['date']],
            ['is_available' => false, 'reason' => $validated['reason'] ?? 'Blocked by owner']
        );

        return back()->with('success', 'Date blocked on availability calendar.');
    }

    public function unblockDate(Request $request, Item $item, ItemAvailability $availability): RedirectResponse
    {
        abort_if($item->owner_id !== $request->user()->id || $availability->item_id !== $item->id, 403);

        $availability->delete();

        return back()->with('success', 'Date unblocked.');
    }

    public function setPrimaryPhoto(Request $request, Item $item, ItemPhoto $photo): RedirectResponse
    {
        abort_if($item->owner_id !== $request->user()->id || $photo->item_id !== $item->id, 403);

        $item->photos()->update(['is_primary' => false]);
        $photo->update(['is_primary' => true]);
        $item->touch();

        return back()->with('success', 'Cover image updated.');
    }
}
