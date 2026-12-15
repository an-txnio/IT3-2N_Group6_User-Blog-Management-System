@extends('finals.main')
@section('title', $entry->title)
@section('content')
<div class="container py-4" style="max-width: 850px;">

    <div class="mb-3 d-flex justify-content-between align-items-center">
        <a href="{{ route('blogs') }}" class="btn btn-outline-secondary btn-sm">
            Back to Blogs
        </a>

        <a href="{{ route('blogs.edit', $entry->blog_no) }}" class="btn">
            Edit Blog
        </a>
    </div>

    
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <span class="badge bg-dark">
                {{ $entry->categories?->category_name ?? 'Uncategorized' }}
            </span>
            <small class="text-muted">
                {{ $entry->created_at?->format('F j, Y • g:i A') }}
            </small>
        </div>

        <div class="card-body p-4">
            <h1 class="card-title mb-2">{{ $entry->title }}</h1>

            <p class="text-muted mb-3">
                By <strong>{{ $entry->authorInfo?->name ?? 'Unknown Author' }}</strong>
            </p>

            @if($entry->desc)
                <p class="lead text-secondary border-start border-3 ps-3 mb-4">
                    {{ $entry->desc }}
                </p>
            @endif

            <div class="blog-body mb-4">
                {!! $entry->body !!}
            </div>

            @if($entry->tags->isNotEmpty())
                <div class="pt-3 border-top">
                    <span class="small text-muted me-2">Tags:</span>
                    @foreach($entry->tags as $tag)
                        <span class="badge rounded-pill text-bg-light border">
                            #{{ $tag->tag_name ?? $tag->name ?? $tag->tagid }}
                        </span>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    

    <div class="card-header bg-white">
        <h5 class="mb-0">Comments ({{ $entry->comments->count() }})</h5>
    </div>

    <div class="card-body p-4">
        @if(session('success'))
            <div class="alert alert-success py-2">
                {{ session('success') }}
            </div>
        @endif

        <form method="POST" action="{{ route('blogs.comments.store', $entry->blog_no) }}" class="mb-4">
            @csrf

            <div class="mb-3">
                
                
                @forelse($entry->comments as $item)
                    <div class="mb-3 pb-3 border-bottom">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <strong>{{ $item->commenter?->commenters_name ?? 'Unknown Commenter' }}</strong>
                            <small class="text-muted">
                                {{ $item->created_at?->diffForHumans() }}
                            </small>
                        </div>
                        <p class="mb-0 text-break">{{ $item->comment_body }}</p>
                    </div>
                @empty
                    <p class="text-muted mb-0">No comments yet.</p>
                @endforelse                
                <label for="commenter_id" class="form-label">Commenter</label>
                <select
                    id="commenter_id"
                    name="commenter_id"
                    class="form-select @error('commenter_id') is-invalid @enderror"
                    required
                >
                    <option value="">Select commenter...</option>
                    @foreach($commenters as $person)
                        <option value="{{ $person->commenters_id }}" {{ (string) old('commenter_id') === (string) $person->commenters_id ? 'selected' : '' }}>
                            {{ $person->commenters_name }}
                        </option>
                    @endforeach
                </select>
                @error('commenter_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="comment_body" class="form-label">Comment</label>
                <textarea
                    id="comment_body"
                    name="comment_body"
                    rows="3"
                    class="form-control @error('comment_body') is-invalid @enderror"
                    placeholder="Write your comment..."
                    required
                >{{ old('comment_body') }}</textarea>
                @error('comment_body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn" style="background-color: #2e2e2e; color: white;">
                Post Comment
            </button>
        </form>
        <hr>
    </div>


</div>
@endsection