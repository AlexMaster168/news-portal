@extends('layouts.app')

@section('title', 'Edit Article')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0">Edit Article</h1>
                <a href="{{ route('user-articles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-1"></i>Back
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form action="{{ route('user-articles.update', $article) }}" method="POST" enctype="multipart/form-data" id="articleForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-lg-8">
                                <div class="mb-3">
                                    <label for="title" class="form-label fw-bold">Title <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $article->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="excerpt" class="form-label fw-bold">Excerpt</label>
                                    <textarea class="form-control @error('excerpt') is-invalid @enderror" id="excerpt" name="excerpt" rows="2">{{ old('excerpt', $article->excerpt) }}</textarea>
                                    @error('excerpt')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="content" class="form-label fw-bold">Content <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" id="content" name="content" rows="12" required>{{ old('content', $article->content) }}</textarea>
                                    @error('content')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-image me-2"></i>Featured Image</h6>
                                    </div>
                                    <div class="card-body">
                                        @if($article->image)
                                            <div id="currentImage" class="text-center mb-3">
                                                <img src="{{ asset('storage/' . $article->image) }}" alt="Current image" class="img-fluid rounded mb-2" id="currentImg">
                                                <br>
                                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeCurrentImage()">
                                                    <i class="fas fa-times me-1"></i>Remove
                                                </button>
                                            </div>
                                        @endif
                                        <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif,image/webp">
                                        @error('image')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                        <div id="newImagePreview" class="text-center mt-3" style="display: none;">
                                            <img src="" alt="New preview" class="img-fluid rounded mb-2" id="newPreviewImg">
                                            <br>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeNewImage()">
                                                <i class="fas fa-times me-1"></i>Remove
                                            </button>
                                        </div>
                                        <small class="text-muted d-block mt-2">JPEG, PNG, JPG, GIF, WEBP. Max 5MB</small>
                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-folder me-2"></i>Category <span class="text-danger">*</span></h6>
                                    </div>
                                    <div class="card-body">
                                        <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                            <option value="">Select category...</option>
                                            @foreach($categories as $category)
                                                <option value="{{ $category->id }}" {{ old('category_id', $article->category_id) == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('category_id')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="card mb-3">
                                    <div class="card-header bg-light">
                                        <h6 class="mb-0"><i class="fas fa-tags me-2"></i>Tags</h6>
                                    </div>
                                    <div class="card-body" style="max-height: 200px; overflow-y: auto;">
                                        @foreach($tags as $tag)
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="tag_{{ $tag->id }}" name="tags[]" value="{{ $tag->id }}" {{ in_array($tag->id, old('tags', $article->tags->pluck('id')->toArray())) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="tag_{{ $tag->id }}">{{ $tag->name }}</label>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-primary w-100 btn-lg">
                                    <i class="fas fa-save me-2"></i>Update Article
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
const imageInput = document.getElementById('image');
const newImagePreview = document.getElementById('newImagePreview');
const newPreviewImg = document.getElementById('newPreviewImg');
const currentImage = document.getElementById('currentImage');

imageInput.addEventListener('change', function(e) {
    const file = e.target.files[0];
    if (file) {
        if (file.size > 5 * 1024 * 1024) {
            alert('File size must be less than 5MB');
            this.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            newPreviewImg.src = e.target.result;
            newImagePreview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
});

function removeCurrentImage() {
    if (confirm('Remove current image?')) {
        currentImage.style.display = 'none';
        imageInput.required = true;
    }
}

function removeNewImage() {
    imageInput.value = '';
    newImagePreview.style.display = 'none';
}
</script>
@endpush
@endsection