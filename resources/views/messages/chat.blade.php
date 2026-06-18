@extends('layouts.app')

@section('title', 'Chat with ' . $user->name)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card" style="height: calc(100vh - 200px);">
                <div class="card-header bg-white d-flex align-items-center">
                    <a href="{{ route('messages.index') }}" class="btn btn-sm btn-outline-secondary me-3">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="position-relative me-3">
                        <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                        @if($user->isOnline())
                            <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 10px; height: 10px;"></span>
                        @endif
                    </div>
                    <div>
                        <h6 class="mb-0">{{ $user->name }}</h6>
                        <small class="text-muted">{{ $user->isOnline() ? 'Online' : 'Offline' }}</small>
                    </div>
                </div>

                <div class="card-body overflow-auto" id="chatContainer" style="background: #f0f2f5;">
                    @forelse($messages as $message)
                        <div class="d-flex {{ $message->sender_id === auth()->id() ? 'justify-content-end' : 'justify-content-start' }} mb-3">
                            @if($message->sender_id !== auth()->id())
                                <img src="{{ $message->sender->avatar_url }}" alt="" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                            @endif
                            <div class="{{ $message->sender_id === auth()->id() ? 'bg-primary text-white' : 'bg-white' }} rounded-3 px-3 py-2 shadow-sm" style="max-width: 70%;">
                                <p class="mb-0">{{ $message->body }}</p>
                                <small class="{{ $message->sender_id === auth()->id() ? 'text-white-50' : 'text-muted' }}" style="font-size: 0.7rem;">
                                    {{ $message->created_at->format('H:i') }}
                                    @if($message->sender_id === auth()->id())
                                        @if($message->is_read)
                                            <i class="fas fa-check-double"></i>
                                        @else
                                            <i class="fas fa-check"></i>
                                        @endif
                                    @endif
                                </small>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-5">
                            <p class="text-muted">No messages yet. Start the conversation!</p>
                        </div>
                    @endforelse
                </div>

                <div class="card-footer bg-white">
                    <form action="{{ route('messages.send', $user) }}" method="POST" id="messageForm">
                        @csrf
                        <div class="input-group">
                            <input type="text" class="form-control" name="body" placeholder="Type a message..." autocomplete="off" required id="messageInput">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const chatContainer = document.getElementById('chatContainer');
chatContainer.scrollTop = chatContainer.scrollHeight;

setInterval(() => {
    fetch('{{ route("messages.check", $user) }}?last_id={{ $messages->last()?->id ?? 0 }}')
        .then(response => response.json())
        .then(messages => {
            messages.forEach(msg => {
                const isMine = msg.sender_id === {{ auth()->id() }};
                const html = `
                    <div class="d-flex ${isMine ? 'justify-content-end' : 'justify-content-start'} mb-3">
                        ${!isMine ? `<img src="${msg.sender?.avatar_url || ''}" alt="" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">` : ''}
                        <div class="${isMine ? 'bg-primary text-white' : 'bg-white'} rounded-3 px-3 py-2 shadow-sm" style="max-width: 70%;">
                            <p class="mb-0">${msg.body}</p>
                            <small class="${isMine ? 'text-white-50' : 'text-muted'}" style="font-size: 0.7rem;">
                                ${new Date(msg.created_at).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}
                            </small>
                        </div>
                    </div>
                `;
                chatContainer.insertAdjacentHTML('beforeend', html);
            });
            chatContainer.scrollTop = chatContainer.scrollHeight;
        });
}, 3000);
</script>
@endpush
@endsection