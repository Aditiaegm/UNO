@extends($layout)

@section('title', 'Notifications – U.N.O')
@section('page-title', 'Notifications')

@section('content')
@if ($layout === 'layouts.renter')
<div class="container py-4 py-lg-5">
@endif
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
    <div>
        <div class="uno-eyebrow mb-1">SYSTEM UPDATES</div>
        <h1 class="uno-display-lg mb-0">Notifications</h1>
    </div>
    @if ($unreadCount > 0)
        <form action="{{ route('notifications.read-all') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-uno-outline btn-sm">
                <i data-lucide="check-check" class="me-1"></i>
                Mark all as read ({{ $unreadCount }})
            </button>
        </form>
    @endif
</div>

<div class="uno-card p-0 overflow-hidden">
    @if ($notifications->isEmpty())
        <div class="p-5 text-center">
            <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                 style="width: 56px; height: 56px; background: var(--uno-rose-soft); color: var(--uno-oxblood);">
                <i data-lucide="bell-off"></i>
            </div>
            <h2 class="h5 fw-semibold mb-1">You are all caught up</h2>
            <p class="text-uno-muted mb-0 small">New notifications will appear here when something happens.</p>
        </div>
    @else
        <div class="list-group list-group-flush">
            @foreach ($notifications as $notification)
                @php
                    $isUnread = is_null($notification->read_at);
                    $title = $notification->data['title'] ?? 'Notification';
                    $message = $notification->data['message'] ?? '';
                    $url = $notification->data['url'] ?? ($notification->data['action_url'] ?? null);
                @endphp
                <div class="list-group-item border-light px-4 py-3 d-flex justify-content-between align-items-start gap-3"
                     style="{{ $isUnread ? 'background-color: var(--uno-rose-soft);' : 'background-color: transparent;' }}">
                    <div class="d-flex gap-3 align-items-start">
                        <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1"
                              style="width: 36px; height: 36px; background: {{ $isUnread ? 'var(--uno-wine)' : 'var(--uno-cream-soft)' }}; color: {{ $isUnread ? '#FFFFFF' : 'var(--uno-charcoal)' }};">
                            <i data-lucide="{{ $isUnread ? 'bell-ring' : 'bell' }}"></i>
                        </span>
                        <div>
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-semibold text-dark">{{ $title }}</span>
                                @if ($isUnread)
                                    <span class="badge rounded-pill" style="background-color: var(--uno-oxblood); color: #FFFFFF; font-size: 0.68rem;">New</span>
                                @endif
                            </div>
                            @if ($message)
                                <p class="text-uno-muted small mb-1 mt-1">{{ $message }}</p>
                            @endif
                            <span class="text-uno-muted" style="font-size: 0.78rem;">
                                {{ $notification->created_at->diffForHumans() }}
                            </span>
                        </div>
                    </div>
                    @if ($url)
                        <a href="{{ $url }}" class="btn btn-sm btn-uno-outline flex-shrink-0">View</a>
                    @endif
                </div>
            @endforeach
        </div>
    @endif
</div>

@if ($notifications->hasPages())
    <div class="mt-4">
        {{ $notifications->links('pagination::bootstrap-5') }}
    </div>
@endif
@if ($layout === 'layouts.renter')
</div>
@endif
@endsection
