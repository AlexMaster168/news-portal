@extends('layouts.app')

@section('title', 'Messages')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4"><i class="fas fa-envelope me-2"></i>Messages</h1>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-body p-0">
                    @forelse($chats as $chat)
                        <a href="{{ route('messages.chat', $chat['user']) }}" class="d-flex align-items-center p-3 text-decoration-none border-bottom chat-item">
                            <div class="position-relative me-3">
                                <img src="{{ $chat['user']->avatar_url }}" alt="{{ $chat['user']->name }}" class="rounded-circle" style="width: 50px; height: 50px; object-fit: cover;">
                                @if($chat['user']->isOnline())
                                    <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle" style="width: 12px; height: 12px;"></span>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h6 class="mb-0 text-dark">{{ $chat['user']->name }}</h6>
                                    @if($chat['last_message'])
                                        <small class="text-muted">{{ $chat['last_message']->created_at->diffForHumans() }}</small>
                                    @endif
                                </div>
                                @if($chat['last_message'])
                                    <p class="text-muted mb-0 small text-truncate" style="max-width: 400px;">
                                        @if($chat['last_message']->sender_id === auth()->id())
                                            <span class="text-secondary">You:</span>
                                        @endif
                                        {{ $chat['last_message']->body }}
                                    </p>
                                @endif
                            </div>
                            @if($chat['unread_count'] > 0)
                                <span class="badge bg-primary rounded-pill ms-2">{{ $chat['unread_count'] }}</span>
                            @endif
                        </a>
                    @empty
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No conversations yet</h5>
                            <p class="text-muted">Start a conversation with someone!</p>
                            <a href="/" class="btn btn-primary">Browse Users</a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
    .chat-item:hover {
        background-color: #f8f9fa;
    }
</style>
@endpush
@endsection