@extends('layouts.admin')

@section('title', 'Categories Management – U.N.O')
@section('page-title', 'Categories Management')

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
        <div class="uno-card p-4 h-100">
            <div class="uno-eyebrow mb-1">NEW TAXONOMY</div>
            <h5 class="uno-subhead mb-3">Add Category</h5>
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="catName" class="form-label small fw-semibold">Category Name <span class="text-danger">*</span></label>
                    <input type="text" id="catName" name="name" value="{{ old('name') }}" class="form-control" placeholder="e.g. Camping Gear" required>
                </div>
                <div class="mb-3">
                    <label for="catIcon" class="form-label small fw-semibold">Icon Key</label>
                    <input type="text" id="catIcon" name="icon" value="{{ old('icon', 'tag') }}" class="form-control" placeholder="camera, laptop, bike, tent, tag">
                </div>
                <div class="mb-3">
                    <label for="catDesc" class="form-label small fw-semibold">Description</label>
                    <textarea id="catDesc" name="description" rows="3" class="form-control" placeholder="What rental listings belong in this category?">{{ old('description') }}</textarea>
                </div>
                <div class="form-check form-switch mb-4">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" id="catActive" name="is_active" value="1" checked>
                    <label class="form-check-label small fw-semibold" for="catActive">Visible in Explore &amp; Maps</label>
                </div>
                <button type="submit" class="btn btn-uno-primary w-100" data-submit-loading="Creating...">
                    <i data-lucide="plus" style="width:15px;height:15px;"></i> Create Category
                </button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="uno-card p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <div class="uno-eyebrow mb-1">PLATFORM CATALOG</div>
                    <h5 class="uno-subhead mb-0">Marketplace Categories ({{ $categories->total() }})</h5>
                </div>
                <form method="GET" action="{{ route('admin.categories.index') }}" class="d-flex gap-2">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control form-control-sm" placeholder="Search category...">
                    <button type="submit" class="btn btn-sm btn-uno-oxblood">Filter</button>
                    @if (request()->filled('q'))
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-sm btn-uno-outline">Reset</a>
                    @endif
                </form>
            </div>

            <div class="table-responsive">
                <table class="table uno-table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Items</th>
                            <th>Status</th>
                            <th class="text-end">Manage</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $category->name }}</div>
                                    <div class="small text-uno-muted">{{ $category->description ?: 'Slug: ' . $category->slug }}</div>
                                </td>
                                <td>
                                    <span class="badge rounded-pill" style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border);">
                                        {{ $category->items_count }} listings
                                    </span>
                                </td>
                                <td>
                                    <x-status-badge :status="$category->is_active ? 'active' : 'inactive'" />
                                </td>
                                <td class="text-end">
                                    <button type="button"
                                            class="btn btn-sm btn-uno-outline me-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editCatModal{{ $category->id }}">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="d-inline" onsubmit="return confirm('Delete category {{ addslashes($category->name) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" @if($category->items_count > 0) title="Categories with existing items cannot be deleted" @endif>
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editCatModal{{ $category->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header border-bottom">
                                                <h5 class="modal-title uno-subhead">Edit Category</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Name</label>
                                                    <input type="text" name="name" value="{{ $category->name }}" class="form-control" required>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-semibold">Description</label>
                                                    <textarea name="description" rows="3" class="form-control">{{ $category->description }}</textarea>
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-semibold">Visibility</label>
                                                    <select name="is_active" class="form-select">
                                                        <option value="1" @selected($category->is_active)>Active</option>
                                                        <option value="0" @selected(!$category->is_active)>Inactive</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer border-top">
                                                <button type="button" class="btn btn-sm btn-uno-outline" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-sm btn-uno-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-uno-muted">No categories match your filter.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $categories->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
