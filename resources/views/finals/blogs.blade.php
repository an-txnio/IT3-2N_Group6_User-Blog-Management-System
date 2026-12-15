@extends('finals.main')
@section('title', 'Blogs')
@section('content')
    <div class="container">
        <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('new.blog') }}" class="btn" style= "background-color: #2e2e2e; color:white;">New Blog</a>
        </div>
     
        <form method="GET" action="{{ route('blogs') }}">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-3">
                    <input
                        class="form-control"
                        type="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search Title"
                        aria-label="Search Title"
                    />
                </div>

                <div class="col-12 col-md-3">
                    <select class="form-select" name="author" aria-label="Filter by author">
                        <option value="">All Authors</option>
                        @foreach($authors as $info)
                            <option value="{{ $info->id }}" {{ (string) request('author') === (string) $info->id ? 'selected' : '' }}>
                                {{ $info->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <select class="form-select" name="category" aria-label="Filter by category">
                        <option value="">All Categories</option>
                        @foreach($category as $info)
                            <option value="{{ $info->catid }}" {{ (string) request('category') === (string) $info->catid ? 'selected' : '' }}>
                                {{ $info->category_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12 col-md-3 d-flex gap-2">
                    <button class="btn w-100 text-nowrap" type="submit" style="background-color: #2e2e2e; color: white;">
                        Filter
                    </button>
                    <a href="{{ route('blogs') }}" class="btn btn-outline-secondary text-nowrap">
                        Reset
                    </a>
                </div>
            </div>
        </form>

<h1 class = "my-3">Blogs</h1>
<div class="row row-cols-1 row-cols-md-3 g-3">
    @foreach($blog as $info)
        <div class="col">
            <div class="card h-100">
                <div class="card-header">
                    {{ $info->categories?->category_name }}
                </div>
                <div class="card-body">
                    <a href="{{ route('blogs.show', $info->blog_no) }}" class="text-decoration-none text-dark">
                        <h5 class="card-title">{{ $info->title }}</h5>
                        <p class="card-text">{{ $info->desc }}</p>
                    </a>

                </div>
                <div class="card-footer">
                    <div class="row align-items-center">
                        <div class="col">
                            <h6 class="mb-0">
                                {{ $info->authorInfo?->name }} • {{ $info->created_at?->format('M j') }}
                            </h6>
                        </div>
                        <div class="col-auto">
                            <div class="btn-group" role="group" aria-label="Basic mixed styles example">
                                <a href="{{ route('blogs.edit', $info->blog_no) }}" class="btn" style="color:blue;">Edit</a>
                                <button 
                                    type="button" 
                                    class="btn btn-danger" 
                                    data-bs-toggle="modal" 
                                    data-bs-target= "#delete-blog-{{ $info->blog_no }}"
                                >Delete</button>
                            </div>
                        </div>
                    </div>                
                </div>
                <div class="modal fade" id="delete-blog-{{ $info->blog_no }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered" style="max-width: 340px;">
                        <form method="POST" action="{{ route('blogs.delete', $info) }}" class="modal-content">
                        @csrf
                        @method('DELETE')

                        <div class="modal-body px-4 py-3 text-start">
                            <strong class="d-block mb-1">Delete Blog?</strong>

                            <p class="small text-muted mb-3 text-break">
                                <strong>{{ $info->title }}</strong> will be moved to Trash.
                                You can restore it later.
                            </p>
                            <div class="d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </div>                
                        </div>                
                        </form>
                    </div>                
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="mt-4 d-flex justify-content-center">
            {{ $blog->links('pagination::bootstrap-4') }}
        </div>
@endsection