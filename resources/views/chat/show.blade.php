@php
    $layout = auth()->user()->isOwner() && session('active_mode') === 'owner'
        ? 'layouts.owner'
        : (auth()->user()->isRenter() ? 'layouts.renter' : 'layouts.public');
    $otherUser = $conversation->renter_id === auth()->id() ? $conversation->owner : $conversation->renter;
    $otherRole = $conversation->renter_id === auth()->id() ? 'Owner' : 'Renter';
@endphp

@extends($layout)

@section('title', 'Chat: ' . ($conversation->item->title ?? 'Conversation') . ' – U.N.O')
@section('page-title', 'Chat with ' . $otherUser->name)

@section('content')
@if ($layout !== 'layouts.owner')
<div class="container py-4 py-lg-5">
@endif
<div class="mb-3">
    <a href="{{ route('messages.index') }}" class="text-decoration-none small text-uno-muted d-inline-flex align-items-center gap-1">
        <i data-lucide="arrow-left" style="width: 14px; height: 14px;"></i>
        <span>All Conversations</span>
    </a>
</div>

<div class="row g-4">
    {{-- Conversation Sidebar --}}
    <div class="col-lg-4 d-none d-lg-block">
        <div class="uno-card overflow-hidden p-0 h-100">
            <div class="p-3 border-bottom" style="background: rgba(255,255,255,0.45); border-color: rgba(255,255,255,0.85) !important;">
                <div class="uno-eyebrow mb-0">CONVERSATIONS ({{ $conversations->count() }})</div>
            </div>
            <div class="list-group list-group-flush" style="max-height: 580px; overflow-y: auto;">
                @foreach ($conversations as $conv)
                    @php
                        $peer = $conv->renter_id === auth()->id() ? $conv->owner : $conv->renter;
                        $isActive = $conv->id === $conversation->id;
                        $unread = $conv->unread_count ?? 0;
                    @endphp
                    <a href="{{ route('messages.show', $conv) }}"
                       class="list-group-item list-group-item-action bg-transparent p-3 border-bottom {{ $isActive ? 'fw-semibold' : '' }}"
                       style="border-color: var(--uno-border) !important; {{ $isActive ? 'background: var(--uno-rose-soft) !important; border-left: 3px solid var(--uno-wine) !important;' : '' }}">
                        <div class="d-flex align-items-center justify-content-between gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <div class="glass-panel overflow-hidden flex-shrink-0" style="width: 42px; height: 42px;">
                                    @if ($conv->item)
                                        <img src="{{ $conv->item->displayImageUrl() }}"
                                             alt="{{ $conv->item->title }}" class="w-100 h-100 object-fit-cover" loading="lazy">
                                    @endif
                                </div>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="small text-truncate text-dark">{{ $peer->name }}</div>
                                    <div class="text-uno-muted text-truncate" style="font-size: 0.74rem;">{{ $conv->item->title ?? 'Item' }}</div>
                                </div>
                            </div>
                            @if ($unread > 0)
                                <span class="badge rounded-pill flex-shrink-0" style="background: var(--uno-wine); color: #FFFFFF; font-size: 0.68rem;">
                                    {{ $unread }}
                                </span>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Active Chat Workspace --}}
    <div class="col-lg-8">
        <div class="uno-card overflow-hidden p-0 d-flex flex-column" style="min-height: 600px;">
            {{-- Chat Header with Participant Info --}}
            <div class="p-3 p-md-4 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-3"
                 style="background: rgba(255,255,255,0.62); border-color: rgba(255,255,255,0.85) !important;">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold flex-shrink-0 text-white"
                         style="width: 44px; height: 44px; background: var(--uno-oxblood);">
                        {{ strtoupper(substr($otherUser->name, 0, 1)) }}
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fw-bold text-dark">{{ $otherUser->name }}</span>
                            <span class="badge rounded-pill px-2 py-1" style="background: var(--uno-cream-soft); color: var(--uno-charcoal); border: 1px solid var(--uno-border); font-size: 0.68rem;">
                                {{ $otherRole }}
                            </span>
                        </div>
                        <div class="small text-uno-muted d-flex align-items-center gap-2">
                            @if ($otherUser->is_verified)
                                <span class="d-inline-flex align-items-center gap-1 fw-medium" style="color: var(--uno-success);">
                                    <i data-lucide="shield-check" style="width: 13px; height: 13px;"></i>
                                    KTP Verified
                                </span>
                            @else
                                <span>Standard Member</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if ($conversation->item && ! $conversation->item->trashed() && auth()->user()->isRenter() && $conversation->renter_id === auth()->id())
                    <a href="{{ route('items.booking.create', $conversation->item) }}" class="btn btn-uno-primary btn-sm d-inline-flex align-items-center gap-1">
                        <i data-lucide="calendar-plus" style="width: 15px; height: 15px;"></i>
                        <span>Rent Now</span>
                    </a>
                @endif
            </div>

            {{-- Item Information Card --}}
            @if ($conversation->item)
                <div class="px-3 px-md-4 py-3 border-bottom" style="background: rgba(247, 247, 244, 0.56); border-color: rgba(255,255,255,0.8) !important;">
                    <div class="glass-panel p-2 p-md-3 d-flex align-items-center justify-content-between gap-3">
                        <div class="d-flex align-items-center gap-3 min-w-0">
                            <div class="rounded-3 overflow-hidden flex-shrink-0 border" style="width: 52px; height: 52px; background: #fff;">
                                <img src="{{ $conversation->item->displayImageUrl() }}"
                                     alt="{{ $conversation->item->title }}" class="w-100 h-100 object-fit-cover">
                            </div>
                            <div class="min-w-0">
                                <div class="uno-eyebrow" style="font-size: 0.62rem;">{{ $conversation->item->category?->name ?? 'Rental Item' }}</div>
                                @if (! $conversation->item->trashed())
                                    <a href="{{ route('items.show', $conversation->item->slug) }}" class="fw-bold text-dark text-decoration-none d-block text-truncate">
                                        {{ $conversation->item->title }}
                                    </a>
                                @else
                                    <span class="fw-bold text-uno-muted d-block text-truncate">{{ $conversation->item->title }} (Archived)</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <x-price-display :amount="$conversation->item->price_per_day" size="sm" />
                            <div class="text-uno-muted" style="font-size: 0.7rem;">{{ $conversation->item->location_city }}</div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Messages Thread --}}
            <div class="p-3 p-md-4 flex-grow-1 d-flex flex-column gap-3" id="chatMessagesBox" style="max-height: 390px; overflow-y: auto;">
                @if ($conversation->messages->isEmpty())
                    <div class="text-center my-auto py-4">
                        <div class="glass-panel d-inline-block p-4">
                            <i data-lucide="message-circle" class="mb-2 text-uno-muted"></i>
                            <div class="text-uno-muted small">
                                Start your conversation about <strong>{{ $conversation->item->title ?? 'this item' }}</strong>. Ask about availability, pickup, or condition!
                            </div>
                        </div>
                    </div>
                @else
                    @foreach ($conversation->messages as $msg)
                        @php $isMine = $msg->sender_id === auth()->id(); @endphp
                        <div class="d-flex {{ $isMine ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="p-3 {{ $isMine ? 'uno-chat-out' : 'uno-chat-in' }}" style="max-width: 78%;">
                                @if ($msg->attachment_path)
                                    <div class="mb-2">
                                        <a href="{{ route('messages.attachment', $msg) }}" target="_blank" rel="noopener">
                                            <img src="{{ route('messages.attachment', $msg) }}"
                                                 alt="Chat image attachment"
                                                 class="img-fluid rounded-3"
                                                 style="max-height: 220px; object-fit: cover;">
                                        </a>
                                    </div>
                                @endif
                                @if ($msg->body)
                                    <div class="small" style="white-space: pre-line;">{{ $msg->body }}</div>
                                @endif
                                <div class="mt-1 d-flex align-items-center justify-content-between gap-2 {{ $isMine ? 'text-white-50' : 'text-uno-muted' }}" style="font-size: 0.68rem;">
                                    <span>{{ $msg->sender->name }} &bull; {{ $msg->created_at->format('d M, H:i') }}</span>
                                    @if ($isMine && $msg->read_at)
                                        <span title="Read">Read</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>

            {{-- Message Composer with Image Attachment --}}
            <form method="POST" action="{{ route('messages.store', $conversation) }}" enctype="multipart/form-data"
                  class="p-3 border-top" style="background: rgba(255,255,255,0.68); border-color: rgba(255,255,255,0.85) !important;">
                @csrf
                <div id="chatAttachmentPreview" class="d-none mb-2 px-2 py-1 glass-panel align-items-center gap-2 small">
                    <i data-lucide="image" style="width: 14px; height: 14px;"></i>
                    <span id="chatAttachmentName"></span>
                    <button type="button" id="clearChatAttachment" class="btn-close btn-sm" aria-label="Remove attachment"></button>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <label for="chatAttachmentInput" class="btn btn-uno-outline px-3 py-2 mb-0 d-inline-flex align-items-center" title="Attach image">
                        <i data-lucide="image-plus" style="width: 18px; height: 18px;"></i>
                        <input type="file" id="chatAttachmentInput" name="attachment" accept="image/jpeg,image/jpg,image/png,image/webp" class="d-none">
                    </label>
                    <input type="text" name="body" id="chatBodyInput" class="form-control" placeholder="Write a message to {{ $otherUser->name }}..." autocomplete="off" autofocus>
                    <button type="submit" class="btn btn-uno-primary d-inline-flex align-items-center gap-2 flex-shrink-0">
                        <i data-lucide="send" style="width: 16px; height: 16px;"></i>
                        <span>Send</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@if ($layout !== 'layouts.owner')
</div>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const box = document.getElementById('chatMessagesBox');
    if (box) box.scrollTop = box.scrollHeight;

    const fileInput = document.getElementById('chatAttachmentInput');
    const preview = document.getElementById('chatAttachmentPreview');
    const previewName = document.getElementById('chatAttachmentName');
    const clearBtn = document.getElementById('clearChatAttachment');

    if (fileInput && preview && previewName) {
        fileInput.addEventListener('change', function () {
            if (fileInput.files && fileInput.files.length > 0) {
                previewName.textContent = fileInput.files[0].name;
                preview.classList.remove('d-none');
                preview.classList.add('d-inline-flex');
            } else {
                preview.classList.add('d-none');
                preview.classList.remove('d-inline-flex');
            }
        });
    }

    if (clearBtn && fileInput && preview) {
        clearBtn.addEventListener('click', function () {
            fileInput.value = '';
            preview.classList.add('d-none');
            preview.classList.remove('d-inline-flex');
        });
    }
});
</script>
@endpush
