<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $query = Category::withCount('items');

        if ($request->filled('q')) {
            $search = trim((string) $request->input('q'));
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        }

        $categories = $query->orderBy('name')->paginate(15)->withQueryString();

        return view('admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'icon' => ['nullable', 'string', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $slug = Str::slug($validated['name']);
        if (Category::where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(4);
        }

        $category = Category::create([
            'name' => trim($validated['name']),
            'slug' => $slug,
            'description' => $validated['description'] ?? null,
            'icon' => $validated['icon'] ?? 'tag',
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'admin.category_created',
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'description' => 'Created category ' . $category->name,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Category "' . $category->name . '" created.');
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:categories,name,' . $category->id],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        $category->update([
            'name' => trim($validated['name']),
            'description' => $validated['description'] ?? null,
            'is_active' => (bool) $validated['is_active'],
        ]);

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'admin.category_updated',
            'subject_type' => Category::class,
            'subject_id' => $category->id,
            'description' => 'Updated category ' . $category->name,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Category updated.');
    }

    public function destroy(Request $request, Category $category): RedirectResponse
    {
        if ($category->items()->withTrashed()->exists()) {
            return back()->with('error', 'Cannot delete category with existing listings. Set it inactive instead.');
        }

        $name = $category->name;
        $category->delete();

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'admin.category_deleted',
            'description' => 'Deleted empty category ' . $name,
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Category deleted.');
    }
}
