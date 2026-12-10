@props(['categories' => collect(), 'activeSlug' => null])

<div class="d-flex flex-wrap gap-2">
    <a href="{{ route('explore') }}" class="uno-cat-pill {{ empty($activeSlug) ? 'active' : '' }}">
        All Categories
    </a>
    @foreach ($categories as $category)
        <a href="{{ route('explore', array_merge(request()->except('page'), ['category' => $category->slug])) }}"
           class="uno-cat-pill {{ $activeSlug === $category->slug ? 'active' : '' }}">
            <span>{{ $category->name }}</span>
            @if (isset($category->items_count))
                <span class="text-uno-muted small">({{ $category->items_count }})</span>
            @endif
        </a>
    @endforeach
</div>
