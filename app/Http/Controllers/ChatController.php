<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Item;
use App\Models\Message;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $conversations = Conversation::with(['item.primaryPhoto', 'renter', 'owner', 'latestMessage'])
            ->withCount([
                'messages as unread_count' => fn ($q) => $q->where('sender_id', '!=', $user->id)->whereNull('read_at'),
            ])
            ->where(function ($q) use ($user) {
                $q->where('renter_id', $user->id)
                  ->orWhere('owner_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->paginate(20);

        return view('chat.index', compact('conversations'));
    }

    public function startOrShow(Request $request, Item $item): RedirectResponse
    {
        $user = $request->user();

        if (! $user->isRenter()) {
            abort(403, 'Only Renter accounts can start a chat with an Owner.');
        }

        if ($item->owner_id === $user->id) {
            return back()->with('error', 'You cannot start a chat on your own item.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'item_id' => $item->id,
                'renter_id' => $user->id,
                'owner_id' => $item->owner_id,
            ],
            [
                'last_message_at' => now(),
            ]
        );

        return redirect()->route('messages.show', $conversation);
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $user = $request->user();

        if ($conversation->renter_id !== $user->id && $conversation->owner_id !== $user->id) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        // Mark incoming messages as read
        $conversation->messages()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $conversation->load(['item.primaryPhoto', 'item.category', 'renter', 'owner', 'messages.sender']);

        $conversations = Conversation::with(['item.primaryPhoto', 'renter', 'owner', 'latestMessage'])
            ->withCount([
                'messages as unread_count' => fn ($q) => $q->where('sender_id', '!=', $user->id)->whereNull('read_at'),
            ])
            ->where(function ($q) use ($user) {
                $q->where('renter_id', $user->id)
                  ->orWhere('owner_id', $user->id);
            })
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();

        return view('chat.show', compact('conversation', 'conversations'));
    }

    public function storeMessage(Request $request, Conversation $conversation): RedirectResponse
    {
        $user = $request->user();

        if ($conversation->renter_id !== $user->id && $conversation->owner_id !== $user->id) {
            abort(403, 'Unauthorized access to this conversation.');
        }

        $validated = $request->validate([
            'body' => ['required_without:attachment', 'nullable', 'string', 'max:2000'],
            'attachment' => ['nullable', 'image', 'mimes:jpeg,jpg,png,webp', 'max:2048'],
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store('chat-attachments', 'local');
        }

        Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $user->id,
            'body' => trim((string) ($validated['body'] ?? '')),
            'attachment_path' => $attachmentPath,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('messages.show', $conversation);
    }

    public function showAttachment(Request $request, Message $message): StreamedResponse
    {
        $user = $request->user();
        $conversation = $message->conversation;

        if ($conversation->renter_id !== $user->id && $conversation->owner_id !== $user->id) {
            abort(403, 'Unauthorized access to this chat attachment.');
        }

        if (! $message->attachment_path || ! Storage::disk('local')->exists($message->attachment_path)) {
            abort(404);
        }

        return Storage::disk('local')->response($message->attachment_path);
    }
}
