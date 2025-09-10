@extends('layouts.app')

@section('title', 'Posts in ' . $category->name)

@section('content')
<div class="container">
    <div class="row">
        <!-- Main Content -->
        <div class="col-lg-8">
            <h1 class="mb-4">{{ __('categories.posts_in') }} "{{ $category->name }}"</h1>

            @if($posts->count() > 0)
                @foreach($posts as $post)
                    <div class="card mb-4">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" class="card-img-top" alt="{{ $post->title }}" style="height: 250px; object-fit: cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            <p class="card-text text-muted">
                                <small>
                                    <i class="fas fa-calendar"></i> {{ $post->published_at->format('M d, Y') }}
                                    <i class="fas fa-user ms-2"></i> {{ $post->user->name }}
                                </small>
                            </p>
                            <p class="card-text">{{ Str::limit(strip_tags($post->body), 150) }}</p>
                            <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-primary">
                                {{ __('posts.read_more') }}
                            </a>
                        </div>
                    </div>
                @endforeach

                <!-- Pagination -->
                <div class="d-flex justify-content-center">
                    {{ $posts->links() }}
                </div>
            @else
                <div class="alert alert-info">
                    <i class="fas fa-info-circle"></i> {{ __('posts.no_posts_in_category') }}
                </div>
            @endif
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
                            <li class="mb-2">
                                <a href="{{ route('home') }}" class="text-decoration-none">
                                    {{ __('categories.all') }}
                                </a>
                            </li>
                            @foreach($categories as $cat)
                                <li class="mb-2">
                                    <a href="{{ route('posts.by-category', $cat->slug) }}" 
                                       class="text-decoration-none {{ $cat->id === $category->id ? 'fw-bold' : '' }}">
                                        {{ $cat->name }}
                                        <span class="badge bg-secondary">{{ $cat->posts_count }}</span>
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