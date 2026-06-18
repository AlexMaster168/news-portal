@extends('layouts.app')

@section('title', $article->title)

@section('content')
<article class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-lg-8">
                <header class="mb-4">
                    <span class="category-badge">{{ $article->category->name }}</span>
                    <h1 class="mt-3 mb-3">{{ $article->title }}</h1>
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $article->user->avatar_url }}" alt="{{ $article->user->name }}" class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                        <div>
                            <span class="fw-bold">{{ $article->user->name }}</span>
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>{{ $article->published_at->format('M d, Y H:i') }}
                                <span class="mx-2">|</span>
                                <i class="fas fa-eye me-1"></i>{{ $article->views }} views
                            </small>
                        </div>
                    </div>
                    @if($article->tags->count())
                    <div class="mb-3">
                        @foreach($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}" class="badge bg-secondary text-decoration-none me-1">{{ $tag->name }}</a>
                        @endforeach
                    </div>
                    @endif
                </header>

                @if($article->image)
                <div class="mb-4">
                    <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded" alt="{{ $article->title }}">
                </div>
                @endif

                <div class="article-content mb-4">
                    {!! nl2br(e($article->content)) !!}
                </div>

                @auth
                <div class="d-flex align-items-center mb-5 p-3 bg-light rounded">
                    <span class="me-3">Was this helpful?</span>
                    <button class="btn btn-sm {{ $article->user_reaction === 'like' ? 'btn-success' : 'btn-outline-success' }} me-2 reaction-btn" data-type="like" data-article="{{ $article->id }}">
                        <i class="fas fa-thumbs-up me-1"></i><span class="likes-count">{{ $article->likes_count }}</span>
                    </button>
                    <button class="btn btn-sm {{ $article->user_reaction === 'dislike' ? 'btn-danger' : 'btn-outline-danger' }} reaction-btn" data-type="dislike" data-article="{{ $article->id }}">
                        <i class="fas fa-thumbs-down me-1"></i><span class="dislikes-count">{{ $article->dislikes_count }}</span>
                    </button>
                </div>
                @endauth

                <hr class="my-5">

                <section class="comments">
                    <h3 class="mb-4"><i class="fas fa-comments me-2"></i>Comments ({{ $article->comments->count() }})</h3>

                    @auth
                    <div class="card mb-4">
                        <div class="card-body">
                            <form action="{{ route('comments.store', $article) }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="mb-3">
                                    <textarea class="form-control" name="body" rows="3" placeholder="Write your comment..." id="commentBody"></textarea>
                                </div>
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <label class="btn btn-sm btn-outline-secondary mb-0">
                                            <i class="fas fa-image me-1"></i>Add Image
                                            <input type="file" name="image" class="d-none" accept="image/*" onchange="previewCommentImage(this)">
                                        </label>
                                        <span id="imageFileName" class="text-muted ms-2 small"></span>
                                        <button type="button" class="btn btn-sm btn-outline-secondary ms-2" onclick="toggleEmojiPicker()">
                                            <i class="fas fa-smile"></i>
                                        </button>
                                    </div>
                                    <button type="submit" class="btn btn-primary">Post Comment</button>
                                </div>
                                <div id="commentImagePreview" class="mt-3" style="display: none;">
                                    <img src="" alt="Preview" class="img-thumbnail" style="max-height: 100px;">
                                    <button type="button" class="btn btn-sm btn-outline-danger ms-2" onclick="removeCommentImage()">Remove</button>
                                </div>
                                <div id="emojiPicker" class="mt-2 p-2 bg-light rounded" style="display: none;">
                                    @foreach(['😀','😂','😍','🤔','👍','👎','❤️','🔥','💯','🎉'] as $emoji)
                                        <button type="button" class="btn btn-sm btn-link" onclick="insertEmoji('{{ $emoji }}')">{{ $emoji }}</button>
                                    @endforeach
                                </div>
                            </form>
                        </div>
                    </div>
                    @else
                    <div class="alert alert-info mb-4">
                        <a href="{{ route('login') }}">Login</a> to post a comment.
                    </div>
                    @endauth

                    @foreach($article->comments->where('parent_id', null) as $comment)
                    <div class="card mb-3">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $comment->user->avatar_url }}" alt="{{ $comment->user->name }}" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover;">
                                    <div>
                                        <strong>{{ $comment->user->name }}</strong>
                                        <small class="text-muted ms-2">{{ $comment->created_at->diffForHumans() }}</small>
                                    </div>
                                </div>
                                @auth
                                    @if(Auth::id() === $comment->user_id)
                                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger"><i class="fas fa-trash"></i></button>
                                    </form>
                                    @endif
                                @endauth
                            </div>
                            <p class="mb-2">{{ $comment->body }}</p>
                            @if($comment->image)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $comment->image) }}" alt="Comment image" class="img-thumbnail" style="max-height: 200px;">
                                </div>
                            @endif

                            @auth
                            <div class="d-flex align-items-center mb-2">
                                <button class="btn btn-sm btn-link text-decoration-none p-0 me-3 comment-reaction-btn {{ $comment->user_reaction === 'like' ? 'text-success' : 'text-muted' }}" data-type="like" data-comment="{{ $comment->id }}">
                                    <i class="fas fa-thumbs-up me-1"></i><span class="likes-count">{{ $comment->likes_count }}</span>
                                </button>
                                <button class="btn btn-sm btn-link text-decoration-none p-0 me-3 comment-reaction-btn {{ $comment->user_reaction === 'dislike' ? 'text-danger' : 'text-muted' }}" data-type="dislike" data-comment="{{ $comment->id }}">
                                    <i class="fas fa-thumbs-down me-1"></i><span class="dislikes-count">{{ $comment->dislikes_count }}</span>
                                </button>
                                <button class="btn btn-sm btn-link text-decoration-none p-0" onclick="toggleReply({{ $comment->id }})">
                                    <i class="fas fa-reply me-1"></i>Reply
                                </button>
                            </div>
                            @endauth

                            @if($comment->replies->count())
                            <div class="ms-4 mt-3">
                                @foreach($comment->replies as $reply)
                                <div class="border-start ps-3 mb-3">
                                    <div class="d-flex align-items-center mb-2">
                                        <img src="{{ $reply->user->avatar_url }}" alt="{{ $reply->user->name }}" class="rounded-circle me-2" style="width: 24px; height: 24px; object-fit: cover;">
                                        <strong class="small">{{ $reply->user->name }}</strong>
                                        <small class="text-muted ms-2">{{ $reply->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1 small">{{ $reply->body }}</p>
                                    @if($reply->image)
                                        <img src="{{ asset('storage/' . $reply->image) }}" alt="Reply image" class="img-thumbnail" style="max-height: 150px;">
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif

                            @auth
                            <div class="mt-3" id="reply-form-{{ $comment->id }}" style="display: none;">
                                <form action="{{ route('comments.store', $article) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                                    <textarea class="form-control mb-2" name="body" rows="2" placeholder="Write your reply..."></textarea>
                                    <label class="btn btn-sm btn-outline-secondary mb-2">
                                        <i class="fas fa-image me-1"></i>Image
                                        <input type="file" name="image" class="d-none" accept="image/*">
                                    </label>
                                    <div>
                                        <button type="submit" class="btn btn-sm btn-primary">Post Reply</button>
                                        <button type="button" class="btn btn-sm btn-secondary" onclick="toggleReply({{ $comment->id }})">Cancel</button>
                                    </div>
                                </form>
                            </div>
                            @endauth
                        </div>
                    </div>
                    @endforeach
                </section>
            </div>

            <div class="col-lg-4">
                @if($relatedArticles->count())
                <div class="sidebar mb-4">
                    <h5 class="mb-3"><i class="fas fa-link me-2"></i>Related Articles</h5>
                    @foreach($relatedArticles as $related)
                    <div class="d-flex mb-3">
                        <div class="flex-shrink-0">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" alt="{{ $related->title }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 80px; height: 60px;">
                                    <i class="fas fa-newspaper text-muted"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="mb-1">
                                <a href="{{ route('articles.show', $related) }}" class="text-decoration-none text-dark">{{ Str::limit($related->title, 50) }}</a>
                            </h6>
                            <small class="text-muted">{{ $related->published_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>
</article>

@push('scripts')
<script>
function toggleReply(commentId) {
    const form = document.getElementById(`reply-form-${commentId}`);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}

function previewCommentImage(input) {
    if (input.files && input.files[0]) {
        document.getElementById('imageFileName').textContent = input.files[0].name;
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('#commentImagePreview img').src = e.target.result;
            document.getElementById('commentImagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

function removeCommentImage() {
    document.querySelector('input[name="image"]').value = '';
    document.getElementById('commentImagePreview').style.display = 'none';
    document.getElementById('imageFileName').textContent = '';
}

function toggleEmojiPicker() {
    const picker = document.getElementById('emojiPicker');
    picker.style.display = picker.style.display === 'none' ? 'block' : 'none';
}

function insertEmoji(emoji) {
    const textarea = document.getElementById('commentBody');
    textarea.value += emoji;
    textarea.focus();
}

document.querySelectorAll('.reaction-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const articleId = this.dataset.article;
        const isLike = this.dataset.type === 'like';

        fetch(`/articles/${articleId}/react`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ is_like: isLike })
        })
        .then(response => response.json())
        .then(data => {
            document.querySelectorAll(`.reaction-btn[data-article="${articleId}"]`).forEach(b => {
                b.classList.remove('btn-success', 'btn-danger');
                b.classList.add('btn-outline-success', 'btn-outline-danger');
            });
            if (data.user_reaction === 'like') {
                document.querySelector(`.reaction-btn[data-article="${articleId}"][data-type="like"]`).classList.replace('btn-outline-success', 'btn-success');
            } else if (data.user_reaction === 'dislike') {
                document.querySelector(`.reaction-btn[data-article="${articleId}"][data-type="dislike"]`).classList.replace('btn-outline-danger', 'btn-danger');
            }
            document.querySelector(`.reaction-btn[data-article="${articleId}"][data-type="like"] .likes-count`).textContent = data.likes;
            document.querySelector(`.reaction-btn[data-article="${articleId}"][data-type="dislike"] .dislikes-count`).textContent = data.dislikes;
        });
    });
});

document.querySelectorAll('.comment-reaction-btn').forEach(btn => {
    btn.addEventListener('click', function() {
        const commentId = this.dataset.comment;
        const isLike = this.dataset.type === 'like';

        fetch(`/comments/${commentId}/react`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'Accept': 'application/json'
            },
            body: JSON.stringify({ is_like: isLike })
        })
        .then(response => response.json())
        .then(data => {
            document.querySelectorAll(`.comment-reaction-btn[data-comment="${commentId}"]`).forEach(b => {
                b.classList.remove('text-success', 'text-danger');
                b.classList.add('text-muted');
            });
            if (data.user_reaction === 'like') {
                document.querySelector(`.comment-reaction-btn[data-comment="${commentId}"][data-type="like"]`).classList.replace('text-muted', 'text-success');
            } else if (data.user_reaction === 'dislike') {
                document.querySelector(`.comment-reaction-btn[data-comment="${commentId}"][data-type="dislike"]`).classList.replace('text-muted', 'text-danger');
            }
            document.querySelector(`.comment-reaction-btn[data-comment="${commentId}"][data-type="like"] .likes-count`).textContent = data.likes;
            document.querySelector(`.comment-reaction-btn[data-comment="${commentId}"][data-type="dislike"] .dislikes-count`).textContent = data.dislikes;
        });
    });
});
</script>
@endpush
@endsection