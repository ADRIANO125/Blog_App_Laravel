@extends('layouts.app')

@section('title', $post->title)

@section('content')
<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <article class="mb-4">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid mb-4 rounded" alt="{{ $post->title }}">
                @endif

                <header class="mb-4">
                    <h1 class="display-5">{{ $post->title }}</h1>
                    <div class="text-muted">
                        <i class="fas fa-calendar"></i> {{ $post->published_at->format('M d, Y') }}
                        <i class="fas fa-user ms-3"></i> {{ $post->user->name }}
                        <i class="fas fa-tag ms-3"></i> 
                        <a href="{{ route('posts.by-category', $post->category->slug) }}" class="text-decoration-none">
                            {{ $post->category->name }}
                        </a>
                    </div>
                </header>

                <div class="post-content">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </article>

            <!-- Comments Section -->
            <section class="mt-5">
                <h3>{{ __('comments.title') }} ({{ $post->comments->count() }})</h3>

                @if($post->comments->count() > 0)
                    <div class="comments-list mt-4">
                        @foreach($post->comments as $comment)
                            <div class="card mb-3">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <h6 class="card-title">{{ $comment->author_name }}</h6>
                                            <small class="text-muted">{{ $comment->created_at->format('M d, Y H:i') }}</small>
                                        </div>
                                    </div>
                                    <p class="card-text mt-2">{{ $comment->content }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                <!-- Add Comment Form -->
                <div class="mt-4">
                    <h4>{{ __('comments.add_comment') }}</h4>
                    
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('comments.store', $post) }}">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="author_name" class="form-label">{{ __('comments.name') }}</label>
                                <input type="text" class="form-control" id="author_name" name="author_name" 
                                       value="{{ old('author_name') }}" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="author_email" class="form-label">{{ __('comments.email') }}</label>
                                <input type="email" class="form-control" id="author_email" name="author_email" 
                                       value="{{ old('author_email') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">{{ __('comments.comment') }}</label>
                            <textarea class="form-control" id="content" name="content" rows="5" 
                                      required>{{ old('content') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ __('comments.submit') }}
                        </button>
                    </form>
                </div>
            </section>
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-tags"></i> {{ __('categories.title') }}</h5>
                </div>
                <div class="card-body">
                    @if($categories->count() > 0)
                        <ul class="list-unstyled">
                            @foreach($categories as $category)
                                <li class="mb-2">
                                    <a href="{{ route('posts.by-category', $category->slug) }}" class="text-decoration-none">
                                        {{ $category->name }}
                                        <span class="badge bg-secondary">{{ $category->posts_count }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection