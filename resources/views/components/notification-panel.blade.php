@php
    $notifications = auth()->check()
        ? auth()->user()->notifications()->latest()->take(5)->get()
        : collect();
    $unreadCount = auth()->check()
        ? auth()->user()->unreadNotifications()->count()
        : 0;
@endphp

<div class="dropdown">
    <button class="btn btn-sm btn-uno-outline position-relative px-2 py-1 d-inline-flex align-items-center" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
        <i data-lucide="bell"></i>
        @if ($unreadCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill" style="background-color: #F5E642; color: #1F1F1F; border: 1px solid rgba(31,31,31,0.2); font-size: 0.62rem;">
                {{ $unreadCount }}
            </span>
        @endif
    </button>
    <div class="dropdown-menu dropdown-menu-end p-0" style="width: 300px;">
        <div class="px-3 py-2 border-bottom d-flex justify-content-between align-items-center" style="background: rgba(247,247,244,0.72); border-radius: 16px 16px 0 0;">
            <span class="uno-eyebrow text-dark">Notifications</span>
            <a href="{{ route('notifications.index') }}" class="small text-dark text-decoration-none fw-semibold">View all</a>
        </div>
        @if ($notifications->isEmpty())
            <div class="p-3 text-center small text-uno-muted">
                No notifications yet.
            </div>
        @else
            <div class="list-group list-group-flush">
                @foreach ($notifications as $notification)
                    <div class="list-group-item bg-transparent px-3 py-2 small {{ is_null($notification->read_at) ? 'fw-semibold' : '' }}"
                         style="{{ is_null($notification->read_at) ? 'background: rgba(245,230,66,0.16) !important;' : '' }}">
                        <div>{{ $notification->data['title'] ?? ($notification->data['message'] ?? 'Update') }}</div>
                        <div class="text-uno-muted" style="font-size: 0.72rem;">{{ $notification->created_at->diffForHumans() }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
