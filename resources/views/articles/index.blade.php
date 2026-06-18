@extends('layouts.app')

@section('title', 'Articles')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-4">
                @if(request('search'))
                    Search results for: "{{ request('search') }}"
                @elseif(request('category'))
                    Category: {{ request('category') }}
                @elseif(request('tag'))
                    Tag: {{ request('tag') }}
                @else
                    All Articles
                @endif
            </h1>

            @forelse($articles as $article)
            <div class="card mb-4">
                <div class="row g-0">
                    <div class="col-md-4">
                        @if($article->image)
                            <img src="{{ asset('storage/' . $article->image) }}" class="img-fluid rounded-start h-100" alt="{{ $article->title }}" style="object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center h-100 rounded-start" style="min-height: 150px;">
                                <i class="fas fa-newspaper fa-2x text-muted"></i>
                            </div>
                        @endif
                    </div>
                    <div class="col-md-8">
                        <div class="card-body">
                            <span class="category-badge">{{ $article->category->name }}</span>
                            <h5 class="card-title mt-2">
                                <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-dark">{{ $article->title }}</a>
                            </h5>
                            <p class="card-text text-muted">{{ Str::limit($article->excerpt ?? strip_tags($article->content), 150) }}</p>
                            <div class="d-flex align-items-center text-muted small">
                                <span><i class="fas fa-user me-1"></i>{{ $article->user->name }}</span>
                                <span class="mx-2">|</span>
                                <span><i class="fas fa-clock me-1"></i>{{ $article->published_at->diffForHumans() }}</span>
                                <span class="mx-2">|</span>
                                <span><i class="fas fa-eye me-1"></i>{{ $article->views }} views</span>
                            </div>
                            @if($article->tags->count())
                            <div class="mt-2">
                                @foreach($article->tags as $tag)
                                    <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}" class="badge bg-secondary text-decoration-none me-1">{{ $tag->name }}</a>
                                @endforeach
                            </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">No articles found.</div>
            @endforelse

            {{ $articles->withQueryString()->links('pagination::bootstrap-5') }}
        </div>

        <div class="col-lg-4">
            <div class="sidebar mb-4">
                <h5 class="mb-3"><i class="fas fa-search me-2"></i>Search</h5>
                <form action="{{ route('articles.index') }}" method="GET">
                    <div class="input-group">
                        <input type="text" class="form-control" name="search" placeholder="Search articles..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection