@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <h1 class="mb-2">{{ $category->name }}</h1>
            @if($category->description)
                <p class="text-muted mb-4">{{ $category->description }}</p>
            @endif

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
                            <h5 class="card-title">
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
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info">No articles in this category yet.</div>
            @endforelse

            {{ $articles->links('pagination::bootstrap-5') }}
        </div>

        <div class="col-lg-4">
            <div class="sidebar">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>About Category</h5>
                <p class="text-muted">{{ $category->description ?? 'Browse all articles in this category.' }}</p>
                <p class="text-muted mb-0"><strong>{{ $articles->total() }}</strong> articles</p>
            </div>
        </div>
    </div>
</div>
@endsection