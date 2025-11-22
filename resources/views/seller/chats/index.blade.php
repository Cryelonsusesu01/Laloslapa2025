@extends('seller.layouts.app')

@section('title', 'Seller Messages')
@section('page_title', 'Messages')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('seller.dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Messages</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- Chat List -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Conversations</h3>
                    <div class="card-tools">
                        <div class="input-group input-group-sm" style="width: 200px;">
                            <input type="text" name="table_search" class="form-control float-right" placeholder="Search conversations...">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-default">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <tbody>
                                @forelse($chats as $chat)
                                <tr class="chat-item {{ $chat->id == $activeChat?->id ? 'bg-light' : '' }}
                                    {{ $chat->getUnreadMessagesCount(auth()->id()) > 0 ? 'unread-chat' : '' }}"
                                    onclick="selectChat({{ $chat->id }})"
                                    style="cursor: pointer;">
                                    <td style="width: 60px;">
                                        <div class="position-relative">
                                            <img src="https://ui-avatars.com/api/?name={{ urlencode($chat->buyer->name) }}&background=random"
                                                 alt="{{ $chat->buyer->name }}"
                                                 class="img-circle img-size-50">
                                            @if($chat->is_active)
                                            <span class="position-absolute bottom-0 right-0 badge badge-success badge-dot"></span>
                                            @endif
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <div class="font-weight-bold text-truncate" style="max-width: 150px;">
                                                {{ $chat->buyer->name }}
                                                @if($chat->getUnreadMessagesCount(auth()->id()) > 0)
                                                <span class="badge badge-danger ml-1">{{ $chat->getUnreadMessagesCount(auth()->id()) }}</span>
                                                @endif
                                            </div>
                                            <small class="text-muted text-truncate" style="max-width: 150px;">
                                                @if($chat->lastMessage)
                                                    {{ Str::limit($chat->lastMessage->message, 30) }}
                                                @else
                                                    No messages yet
                                                @endif
                                            </small>
                                            <small class="text-muted">
                                                @if($chat->lastMessage)
                                                    {{ $chat->lastMessage->created_at->diffForHumans() }}
                                                @else
                                                    {{ $chat->created_at->diffForHumans() }}
                                                @endif
                                            </small>
                                        </div>
                                    </td>
                                    <td class="text-right">
                                        <small class="text-muted">
                                            Order #{{ $chat->order->order_no }}
                                        </small>
                                        <br>
                                        <span class="badge badge-{{ $chat->order->status === 'completed' ? 'success' : 'warning' }} badge-sm">
                                            {{ ucfirst($chat->order->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4">
                                        <div class="empty-state">
                                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                                            <h5>No conversations yet</h5>
                                            <p class="text-muted">You don't have any active conversations with customers.</p>
                                        </div>
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- Pagination -->
                @if($chats->hasPages())
                <div class="card-footer clearfix">
                    {{ $chats->links() }}
                </div>
                @endif
            </div>
        </div>

        <!-- Chat Messages -->
        <div class="col-md-8">
            @if($activeChat)
            <div class="card direct-chat direct-chat-primary">
                <div class="card-header">
                    <h3 class="card-title">
                        <div class="d-flex align-items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($activeChat->buyer->name) }}&background=random"
                                 alt="{{ $activeChat->buyer->name }}"
                                 class="img-circle img-size-32 mr-2">
                            <div>
                                <div class="font-weight-bold">{{ $activeChat->buyer->name }}</div>
                                <small class="text-muted">
                                    Order: <a href="{{ route('seller.orders.show', $activeChat->order) }}">#{{ $activeChat->order->order_no }}</a>
                                    • {{ $activeChat->order->status }}
                                </small>
                            </div>
                        </div>
                    </h3>
                    <div class="card-tools">
                        <button type="button" class="btn btn-tool" data-toggle="tooltip" title="Mark as read" onclick="markAllAsRead({{ $activeChat->id }})">
                            <i class="fas fa-check-double"></i>
                        </button>
                        <button type="button" class="btn btn-tool" data-card-widget="collapse">
                            <i class="fas fa-minus"></i>
                        </button>
                    </div>
                </div>
                <!-- /.card-header -->
                <div class="card-body">
                    <div class="direct-chat-messages" id="chat-messages" style="height: 400px; overflow-y: auto;">
                        @foreach($activeChat->messages->sortBy('created_at') as $message)
                        <div class="direct-chat-msg {{ $message->sender_id == auth()->id() ? 'right' : '' }}">
                            <div class="direct-chat-infos clearfix">
                                <span class="direct-chat-name {{ $message->sender_id == auth()->id() ? 'float-right' : 'float-left' }}">
                                    {{ $message->sender_id == auth()->id() ? 'You' : $activeChat->buyer->name }}
                                </span>
                                <span class="direct-chat-timestamp {{ $message->sender_id == auth()->id() ? 'float-left' : 'float-right' }}">
                                    {{ $message->created_at->format('M j, H:i') }}
                                    @if($message->sender_id == auth()->id())
                                        @if($message->read_at)
                                        <i class="fas fa-check-double text-success ml-1" title="Read {{ $message->read_at->diffForHumans() }}"></i>
                                        @else
                                        <i class="fas fa-check text-muted ml-1" title="Sent"></i>
                                        @endif
                                    @endif
                                </span>
                            </div>
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($message->sender->name) }}&background=random"
                                 alt="{{ $message->sender->name }}"
                                 class="direct-chat-img">
                            <div class="direct-chat-text">
                                {!! nl2br(e($message->message)) !!}

                                @if($message->hasAttachments())
                                <div class="mt-2">
                                    @foreach($message->attachments as $attachment)
                                    <div class="attachment-item">
                                        <i class="fas fa-paperclip mr-1"></i>
                                        <a href="{{ asset('storage/' . $attachment) }}" target="_blank" class="text-primary">
                                            {{ basename($attachment) }}
                                        </a>
                                        <small class="text-muted">({{ round(filesize(storage_path('app/public/' . $attachment)) / 1024, 1) }} KB)</small>
                                    </div>
                                    @endforeach
                                </div>
                                @endif
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
                <!-- /.card-body -->
                <div class="card-footer">
                    <form id="message-form" action="{{ route('seller.chats.message', $activeChat) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="message" id="message-input" placeholder="Type Message ..." class="form-control" required>
                            <div class="input-group-append">
                                <button type="button" class="btn btn-primary" onclick="toggleAttachment()">
                                    <i class="fas fa-paperclip"></i>
                                </button>
                                <button type="submit" class="btn btn-success" id="send-button">
                                    <i class="far fa-paper-plane"></i> Send
                                </button>
                            </div>
                        </div>
                        <div id="attachment-section" class="mt-2" style="display: none;">
                            <div class="form-group">
                                <label for="attachments">Attachments (Max: 5MB each)</label>
                                <input type="file" name="attachments[]" id="attachments" class="form-control-file" multiple>
                                <small class="form-text text-muted">
                                    You can attach multiple files. Supported formats: images, pdf, doc, docx
                                </small>
                            </div>
                        </div>
                    </form>
                </div>
                <!-- /.card-footer-->
            </div>
            @else
            <div class="card">
                <div class="card-body text-center py-5">
                    <div class="empty-chat-state">
                        <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                        <h4>Select a conversation</h4>
                        <p class="text-muted">Choose a conversation from the list to start messaging</p>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Mark as Read Modal -->
<div class="modal fade" id="markReadModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Mark as Read</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Are you sure you want to mark all messages in this conversation as read?</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-primary" id="confirm-mark-read">Mark as Read</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentChatId = {{ $activeChat?->id ?? 'null' }};
    let pollingInterval;

    document.addEventListener('DOMContentLoaded', function() {
        // Auto-scroll to bottom of chat
        scrollToBottom();

        // Start polling for new messages if chat is active
        if (currentChatId) {
            startPolling();
        }

        // Message form submission
        const messageForm = document.getElementById('message-form');
        if (messageForm) {
            messageForm.addEventListener('submit', function(e) {
                e.preventDefault();
                sendMessage();
            });
        }

        // Enter key to send message
        const messageInput = document.getElementById('message-input');
        if (messageInput) {
            messageInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    sendMessage();
                }
            });
        }

        // Initialize tooltips
        $('[data-toggle="tooltip"]').tooltip();
    });

    function selectChat(chatId) {
        window.location.href = `{{ route('seller.chats.index') }}?chat=${chatId}`;
    }

    function toggleAttachment() {
        const attachmentSection = document.getElementById('attachment-section');
        attachmentSection.style.display = attachmentSection.style.display === 'none' ? 'block' : 'none';
    }

    function sendMessage() {
        const form = document.getElementById('message-form');
        const formData = new FormData(form);
        const sendButton = document.getElementById('send-button');
        const messageInput = document.getElementById('message-input');

        // Disable send button
        sendButton.disabled = true;
        sendButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Sending...';

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            }
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Clear message input and hide attachment section
                messageInput.value = '';
                document.getElementById('attachment-section').style.display = 'none';
                document.getElementById('attachments').value = '';

                // Reload messages
                loadMessages();
            } else {
                alert('Failed to send message: ' + (data.message || 'Unknown error'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Failed to send message. Please try again.');
        })
        .finally(() => {
            // Re-enable send button
            sendButton.disabled = false;
            sendButton.innerHTML = '<i class="far fa-paper-plane"></i> Send';
        });
    }

    function loadMessages() {
        if (!currentChatId) return;

        fetch(`{{ route('seller.chats.index') }}?chat=${currentChatId}&partial=true`)
            .then(response => response.text())
            .then(html => {
                // This would update the messages area
                // In a real implementation, you might want to use a more efficient method
                location.reload();
            })
            .catch(error => console.error('Error loading messages:', error));
    }

    function startPolling() {
        pollingInterval = setInterval(() => {
            checkNewMessages();
        }, 5000); // Check every 5 seconds
    }

    function checkNewMessages() {
        if (!currentChatId) return;

        fetch(`/seller/chats/${currentChatId}/messages/latest`)
            .then(response => response.json())
            .then(data => {
                if (data.has_new_messages) {
                    loadMessages();
                }
            })
            .catch(error => console.error('Error checking messages:', error));
    }

    function scrollToBottom() {
        const chatMessages = document.getElementById('chat-messages');
        if (chatMessages) {
            chatMessages.scrollTop = chatMessages.scrollHeight;
        }
    }

    function markAllAsRead(chatId) {
        $('#markReadModal').modal('show');

        document.getElementById('confirm-mark-read').onclick = function() {
            fetch(`/seller/chats/${chatId}/mark-read`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    location.reload();
                }
            })
            .catch(error => console.error('Error:', error))
            .finally(() => {
                $('#markReadModal').modal('hide');
            });
        };
    }

    // Clean up polling when leaving the page
    window.addEventListener('beforeunload', function() {
        if (pollingInterval) {
            clearInterval(pollingInterval);
        }
    });
</script>
@endpush

@push('styles')
<style>
    .chat-item:hover {
        background-color: #f8f9fa !important;
    }

    .unread-chat {
        background-color: #fff3cd !important;
        border-left: 3px solid #ffc107;
    }

    .direct-chat-messages {
        padding: 10px;
        height: 400px;
        overflow-y: auto;
    }

    .direct-chat-text {
        border-radius: 10px;
        padding: 10px 15px;
        margin: 5px 0;
    }

    .direct-chat-msg .direct-chat-text {
        background: #d2d6de;
        border-color: #d2d6de;
    }

    .direct-chat-msg.right .direct-chat-text {
        background: #007bff;
        color: white;
        border-color: #007bff;
    }

    .badge-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        padding: 0;
        border: 2px solid white;
    }

    .attachment-item {
        padding: 5px;
        background: rgba(255,255,255,0.2);
        border-radius: 5px;
        margin: 2px 0;
    }

    .empty-state, .empty-chat-state {
        padding: 40px 20px;
    }

    .img-size-32 {
        width: 32px;
        height: 32px;
        object-fit: cover;
    }

    .img-size-50 {
        width: 50px;
        height: 50px;
        object-fit: cover;
    }
</style>
@endpush
