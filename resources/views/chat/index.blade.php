@php
    $layout = auth()->user()->isOwner() && session('active_mode') === 'owner'
        ? 'layouts.owner'
        : (auth()->user()->isRenter() ? 'layouts.renter' : 'layouts.public');
@endphp

@extends($layout)

@section('title', 'Messages – U.N.O')
@section('page-title', 'Messages')

@section('content')
@if ($layout !== 'layouts.owner')
<div class="container py-4 py-lg-5">
@endif
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end mb-4 gap-2">
    <div>
        <div class="uno-eyebrow mb-1">DIRECT INBOX</div>
        <h1 class="uno-display-lg mb-0">Conversations</h1>
    </div>
    <a href="{{ route('explore') }}" class="btn btn-uno-outline btn-sm">Explore Items</a>
</div>

@if ($conversations->isEmpty())
    <x-empty-state lucide="message-circle" title="No conversations yet" message="Open any item detail page and click Chat Owner to ask questions before renting.">
        <a href="{{ route('explore') }}" class="btn btn-uno-primary btn-sm">Explore Items</a>
    </x-empty-state>
@else
    <div class="uno-card overflow-hidden p-0">
        <div class="list-group list-group-flush">
            @foreach ($conversations as $conv)
                @php
                    $otherUser = $conv->renter_id === auth()->id() ? $conv->owner : $conv->renter;
                    $hasUnread = ($conv->unread_count ?? 0) > 0;
                @endphp
                <a href="{{ route('messages.show', $conv) }}"
                   class="list-group-item list-group-item-action bg-transparent p-3 p-md-4 d-flex align-items-center justify-content-between gap-3 border-bottom"
                   style="border-color: var(--uno-border) !important; {{ $hasUnread ? 'background: var(--uno-rose-soft) !important;' : '' }}">
                    <div class="d-flex align-items-center gap-3 min-w-0">
                        <div class="glass-panel overflow-hidden flex-shrink-0 d-flex align-items-center justify-content-center" style="width: 58px; height: 58px;">
                            @if ($conv->item)
                                <img src="{{ $conv->item->displayImageUrl() }}"
                                     alt="{{ $conv->item->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                            @else
                                <i data-lucide="package" class="text-uno-muted"></i>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <div class="d-flex align-items-center gap-2 flex-wrap">
                                <span class="fw-bold text-dark">{{ $otherUser->name }}</span>
                                @if ($otherUser->is_verified)
                                    <i data-lucide="shield-check" style="width: 14px; height: 14px; color: var(--uno-success);"></i>
                                @endif
                                <span class="small text-uno-muted">&bull; {{ $conv->item->title ?? 'Item' }}</span>
                                @if ($hasUnread)
                                    <span class="badge rounded-pill" style="background: var(--uno-wine); color: #FFFFFF; font-size: 0.68rem;">
                                        {{ $conv->unread_count }} unread
                                    </span>
                                @endif
                            </div>
                            <div class="small text-uno-muted text-truncate mt-1">
                                @if ($conv->latestMessage?->attachment_path && !$conv->latestMessage?->body)
                                    Sent an image attachment
                                @else
                                    {{ $conv->latestMessage?->body ?? 'Conversation started. Send a message!' }}
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="text-end flex-shrink-0">
                        <div class="small text-uno-muted">{{ ($conv->last_message_at ?? $conv->updated_at)->diffForHumans() }}</div>
                        @if ($conv->item)
                            <div class="uno-price small mt-1">Rp {{ number_format($conv->item->price_per_day, 0, ',', '.') }}/day</div>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>
    </div>
    <div class="mt-4">{{ $conversations->links('pagination::bootstrap-5') }}</div>
@endif
@if ($layout !== 'layouts.owner')
</div>
@endif
@endsection
