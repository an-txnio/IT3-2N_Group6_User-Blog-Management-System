@extends('finals.main')
@section('title', 'Edit Blog')
@section('content')
<form method="POST" action="{{ route('blogs.update', $entry->blog_no) }}">
    @csrf
    @method('PUT')

<div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-8">
                
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <h1 class="mb-3">Edit Blog Post #{{ $entry->blog_no }}</h1>
                        <a href="{{ route('blogs') }}" class="btn btn-sm btn-outline-secondary">
                            Back to Blogs
                        </a>
                    </div>

                    <div class="card-body">
                        <form method="POST" action="{{ route('blogs.update', $entry->blog_no) }}">
                            @csrf
                            @method('PUT')
                            <div class="row g-2 align-items-center">
                                <div class="col-12 col-md-6">
                                    <label for="edit_author" class="form-label">Author</label>
                                    <select id="edit_author" class="form-select" name="Author" required>
                                        @foreach($author as $info)
                                            <option
                                                value="{{ $info->id }}"
                                                {{ (string) old('Author', $entry->author) === (string) $info->id ? 'selected' : '' }}
                                            >
                                                {{ $info->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12 col-md-6">
                                    <label for="edit_category" class="form-label">Category</label>
                                    <select id="edit_category" class="form-select" name="Category" required>
                                        @foreach($category as $info)
                                            <option
                                                value="{{ $info->catid }}"
                                                {{ (string) old('Category', $entry->category) === (string) $info->catid ? 'selected' : '' }}
                                            >
                                                {{ $info->category_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>                                
                            </div>


                            <div class="mb-3">
                                <label for="edit_title" class="form-label">Title</label>
                                <input
                                    id="edit_title"
                                    type="text"
                                    class="form-control"
                                    name="Title"
                                    value="{{ old('Title', $entry->title) }}"
                                    required
                                >
                            </div>

                            <div class="mb-3">
                                <label for="edit_desc" class="form-label">Description</label>
                                <textarea
                                    id="edit_desc"
                                    class="form-control"
                                    name="Description"
                                    rows="2"
                                    required
                                >{{ old('Description', $entry->desc) }}</textarea>
                            </div>

                            <div class="mb-4">
                                <label class="form-label d-block">Tags (Optional)</label>
                                @foreach($tags as $tag)
                                    <div class="form-check form-check-inline">
                                        <input
                                            class="form-check-input"
                                            type="checkbox"
                                            name="tags[]"
                                            value="{{ $tag->tagid }}"
                                            id="edit_tag_{{ $tag->tagid }}"
                                            {{ in_array((string) $tag->tagid, $selectedTags, true) ? 'checked' : '' }}
                                        >
                                        <label class="form-check-label" for="edit_tag_{{ $tag->tagid }}">
                                            #{{ $tag->tag_name }}
                                        </label>
                                    </div>
                                @endforeach
                            </div>                            

                            <div class="mb-3">
                                    <label for="quillEditor" class="form-label">Body</label>

                                    <div class="quill-wrapper">
                                    <div id="quillEditor"></div>
                                    </div>

                                    <input
                                    type="hidden"
                                    id="bodyInput"
                                    name="Body"
                                    value="{{ old('Body', $entry->body) }}"
                                    required
                                    >
                            </div>

                            <div class="d-flex gap-2">
                                <button
                                    type="submit"
                                    class="btn text-nowrap"
                                    style="background-color: #2e2e2e; color: white;"
                                >
                                    Save Changes
                                </button>
                                <a href="{{ route('blogs') }}" class="btn btn-outline-secondary text-nowrap">
                                    Cancel
                                </a>
                            </div>
                        </form>
                    </div>
                
            </div>
        </div>
    </div>
</form>
@endsection