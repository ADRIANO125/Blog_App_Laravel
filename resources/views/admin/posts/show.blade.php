@extends('layouts.admin')

@section('title', 'Post Details')
@section('page-title', $post->title)

@section('page-actions')
    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-primary">
        <i class="fas fa-edit"></i> Edit Post
    </a>
    <a href="{{ route('posts.show', $post->slug) }}" class="btn btn-success" target="_blank">
        <i class="fas fa-external-link-alt"></i> View Post
    </a>
@endsection

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card">
            <div class="card-body">
                @if($post->image)
                    <img src="{{ asset('storage/' . $post->image) }}" class="img-fluid mb-4 rounded" alt="{{ $post->title }}">
                @endif
                
                <h2>{{ $post->title }}</h2>
                
                <div class="mb-3">
                    <span class="badge bg-primary">{{ $post->category->name }}</span>
                    @if($post->published_at)
                        <span class="badge bg-success">Published</span>
                    @else
                        <span class="badge bg-warning">Draft</span>
                    @endif
                </div>
                
                <div class="mb-4">
                    <strong>Author:</strong> {{ $post->user->name }}<br>
                    <strong>Created:</strong> {{ $post->created_at->format('M d, Y H:i') }}<br>
                    @if($post->published_at)
                        <strong>Published:</strong> {{ $post->published_at->format('M d, Y H:i') }}<br>
                    @endif
                </div>
                
                <div class="post-content">
                    {!! nl2br(e($post->body)) !!}
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card">
            <div class="card-header">
                <h5>Post Statistics</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-6">
                        <h4>{{ $post->comments->count() }}</h4>
                        <small class="text-muted">Comments</small>
                    </div>
                    <div class="col-6">
                        <h4>{{ $post->created_at->diffForHumans() }}</h4>
                        <small class="text-muted">Created</small>
                    </div>
                </div>
            </div>
        </div>
        
        @if($post->comments->count() > 0)
            <div class="card mt-3">
                <div class="card-header">
                    <h5>Recent Comments</h5>
                </div>
                <div class="card-body">
                    @foreach($post->comments->take(5) as $comment)
                        <div class="mb-3 pb-2 border-bottom">
                            <strong>{{ $comment->author_name }}</strong>
                            <small class="text-muted">{{ $comment->created_at->diffForHumans() }}</small>
                            <p class="mt-1 mb-0">{{ Str::limit($comment->content, 100) }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection