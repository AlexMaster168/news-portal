@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <h1 class="display-4 fw-bold mb-3">Welcome to {{ config('app.name', 'News Portal') }}</h1>
                <p class="lead mb-4">Stay updated with the latest news, articles, and stories from around the world.</p>
                <a href="{{ route('articles.index') }}" class="btn btn-light btn-lg">Browse Articles</a>
            </div>
        </div>
    </div>
</div>

<div class="container py-5">
    @if($featuredArticles->count())
    <section class="mb-5">
        <h2 class="mb-4"><i class="fas fa-star text-warning me-2"></i>Featured Articles</h2>
        <div class="row">
            @foreach($featuredArticles as $article)
            <div class="col-md-4 mb-4">
                <div class="card article-card h-100">
                    @if($article->image)
                        <img src="{{ asset('storage/' . $article->image) }}" class="card-img-top" alt="{{ $article->title }}">
                    @else
                        <div class="card-img-top bg-primary d-flex align-items-center justify-content-center" style="height: 200px;">
                            <i class="fas fa-newspaper fa-3x text-white"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <span class="category-badge mb-2">{{ $article->category->name }}</span>
                        <h5 class="card-title mt-2">
                            <a href="{{ route('articles.show', $article) }}" class="text-decoration-none text-dark">{{ $article->title }}</a>
                        </h5>
                        <p class="card-text text-muted">{{ Str::limit($article->excerpt ?? strip_tags($article->content), 100) }}</p>
                    </div>
                    <div class="card-footer bg-transparent">
                        <small class="text-muted">
                            <i class="fas fa-user me-1"></i>{{ $article->user->name }}
                            <span class="mx-2">|</span>
                            <i class="fas fa-clock me-1"></i>{{ $article->published_at->diffForHumans() }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <section>
                <h2 class="mb-4"><i class="fas fa-clock me-2"></i>Latest Articles</h2>
                @forelse($latestArticles as $article)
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
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="alert alert-info">No articles found.</div>
                @endforelse

                {{ $latestArticles->withQueryString()->links('pagination::bootstrap-5') }}
            </section>
        </div>

        <div class="col-lg-4">
            <div class="sidebar mb-4">
                <h5 class="mb-3"><i class="fas fa-folder me-2"></i>Categories</h5>
                <ul class="list-unstyled">
                    @foreach($categories as $category)
                    <li class="mb-2">
                        <a href="{{ route('categories.show', $category) }}" class="text-decoration-none d-flex justify-content-between align-items-center">
                            <span>{{ $category->name }}</span>
                            <span class="badge bg-primary rounded-pill">{{ $category->articles_count }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            </div>

            <div class="sidebar">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>About Us</h5>
                <p class="text-muted">We are a team of journalists and writers dedicated to bringing you the most accurate and timely news from around the world.</p>
            </div>
        </div>
    </div>
</div>
@endsection