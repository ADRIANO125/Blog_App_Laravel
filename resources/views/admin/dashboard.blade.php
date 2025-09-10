@extends('layouts.admin')

@section('title', __('admin.dashboard'))
@section('page-title', __('admin.dashboard'))

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ __('admin.total_posts') }}</h5>
                        <h2>{{ $stats['posts'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-file-alt fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ __('admin.total_categories') }}</h5>
                        <h2>{{ $stats['categories'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-tags fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ __('admin.total_comments') }}</h5>
                        <h2>{{ $stats['comments'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-comments fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card bg-warning text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h5 class="card-title">{{ __('admin.total_users') }}</h5>
                        <h2>{{ $stats['users'] }}</h2>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>{{ __('admin.recent_posts') }}</h5>
            </div>
            <div class="card-body">
                @if($recentPosts->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentPosts as $post)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ Str::limit($post->title, 40) }}</h6>
                                    <small>{{ $post->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ __('admin.by') }} {{ $post->user->name }}</p>
                                <small>
                                    @if($post->published_at)
                                        <span class="badge bg-success">{{ __('admin.published') }}</span>
                                    @else
                                        <span class="badge bg-warning">{{ __('admin.draft') }}</span>
                                    @endif
                                </small>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-3">
                        <a href="{{ route('admin.posts.index') }}" class="btn btn-sm btn-primary">
                            {{ __('admin.view_all_posts') }}
                        </a>
                    </div>
                @else
                    <p class="text-muted">{{ __('admin.no_posts_yet') }}</p>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                <h5>{{ __('admin.recent_comments') }}</h5>
            </div>
            <div class="card-body">
                @if($recentComments->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($recentComments as $comment)
                            <div class="list-group-item">
                                <div class="d-flex w-100 justify-content-between">
                                    <h6 class="mb-1">{{ $comment->author_name }}</h6>
                                    <small>{{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-1">{{ Str::limit($comment->content, 60) }}</p>
                                <small>{{ __('admin.on') }} {{ Str::limit($comment->post->title, 30) }}</small>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-muted">{{ __('admin.no_comments_yet') }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection