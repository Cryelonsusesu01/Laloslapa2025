<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Chat;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ChatController extends Controller
{
    public function index(Request $request)
    {
        $seller = auth()->user()->seller;

        // Get all chats for this seller with eager loading
        $chats = Chat::with(['buyer', 'order', 'lastMessage'])
            ->where('seller_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        // Get active chat from request or first chat
        $activeChat = null;
        if ($request->has('chat')) {
            $activeChat = Chat::with(['buyer', 'order', 'messages.sender'])
                ->where('id', $request->chat)
                ->where('seller_id', auth()->id())
                ->first();
        } elseif ($chats->count() > 0) {
            $activeChat = $chats->first();
        }

        // Mark messages as read for active chat
        if ($activeChat) {
            $this->markMessagesAsRead($activeChat);
        }

        // If partial request (for AJAX), return only messages
        if ($request->has('partial')) {
            return view('seller.chats.partials.messages', compact('activeChat'));
        }

        return view('seller.chats.index', compact('chats', 'activeChat'));
    }

    public function show(Chat $chat)
    {
        // Verify the chat belongs to the seller
        if ($chat->seller_id !== auth()->id()) {
            abort(403, 'Unauthorized access to this chat.');
        }

        $chat->load(['buyer', 'order', 'messages.sender']);

        // Mark messages as read
        $this->markMessagesAsRead($chat);

        $chats = Chat::with(['buyer', 'order', 'lastMessage'])
            ->where('seller_id', auth()->id())
            ->where('is_active', true)
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        return view('seller.chats.index', compact('chats', 'activeChat'));
    }

    public function active()
    {
        $seller = auth()->user()->seller;

        $activeChats = Chat::with(['buyer', 'order', 'lastMessage'])
            ->where('seller_id', auth()->id())
            ->where('is_active', true)
            ->whereHas('messages') // Only chats with messages
            ->orderBy('last_message_at', 'desc')
            ->paginate(20);

        return view('seller.chats.active', compact('activeChats'));
    }

    public function sendMessage(Request $request, Chat $chat)
    {
        // Verify the chat belongs to the seller
        if ($chat->seller_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this chat.'
            ], 403);
        }

        $request->validate([
            'message' => 'required|string|max:1000',
            'attachments.*' => 'nullable|file|max:5120|mimes:jpg,jpeg,png,gif,pdf,doc,docx,txt'
        ]);

        try {
            $attachments = [];

            // Handle file attachments
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $file) {
                    $path = $file->store('chat-attachments', 'public');
                    $attachments[] = $path;
                }
            }

            // Create message
            $message = Message::create([
                'chat_id' => $chat->id,
                'sender_id' => auth()->id(),
                'message' => $request->message,
                'attachments' => $attachments
            ]);

            // Update chat's last message time
            $chat->update([
                'last_message_at' => now()
            ]);

            // TODO: Send notification to buyer

            return response()->json([
                'success' => true,
                'message' => $message->load('sender')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to send message: ' . $e->getMessage()
            ], 500);
        }
    }

    public function markAsRead(Chat $chat)
    {
        if ($chat->seller_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this chat.'
            ], 403);
        }

        $this->markMessagesAsRead($chat);

        return response()->json(['success' => true]);
    }

    public function getLatestMessages(Chat $chat)
    {
        if ($chat->seller_id !== auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this chat.'
            ], 403);
        }

        $lastMessageId = request('last_message_id', 0);

        $newMessages = $chat->messages()
            ->where('id', '>', $lastMessageId)
            ->where('sender_id', '!=', auth()->id()) // Only messages from buyer
            ->whereNull('read_at')
            ->exists();

        return response()->json([
            'has_new_messages' => $newMessages
        ]);
    }

    private function markMessagesAsRead(Chat $chat)
    {
        // Mark all unread messages from buyer as read
        $chat->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }
}
