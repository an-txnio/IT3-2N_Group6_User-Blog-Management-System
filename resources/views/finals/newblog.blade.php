@extends('finals.main')
@section('title', 'New Blog')
@section('content')
    <div class="container py-4">
        <div class="row">
            <div>
                <h1>New Blog</h1>
                <form method="POST" action="{{route('new.blog')}}">
                    @csrf
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-md-6">
                            <label>Authors</label>
                            <select class="form-select" name="Author" aria-label="Default select example">
                                <option selected> </option>
                                @foreach($author as $info)
                                <option value="{{$info->id}}">{{$info->name}}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-12 col-md-6">
                            <label>Category</label>
                            <select class="form-select" name="Category" aria-label="Default select example">
                                <option selected> </option>
                                @foreach($category as $info)
                                <option value="{{$info->catid}}">{{$info->category_name}}</option>
                                @endforeach
                            </select>
                        </div>   
                    </div>
                 

                    <div class="mb-3">
                        <label>Title</label>
                        <input type="text" name="Title" class="form-control" placeholder="Title" required>
                    </div>

                    <div class="mb-3">
                        <label>Description</label>
                        <input type="text" name="Description" class="form-control" placeholder="Description" required>
                    </div>
                    
                    <div class="mb-3 mt-2">
                        <label class="form-label">Tags (Optional)</label>
                        <div class="row">
                            
                            @foreach($tags as $tag)
                            <div class="col-12 col-md-2">
                                <div class="form-check">
                                    <input
                                    class="form-check-input"
                                    type="checkbox"
                                    name="tags[]"
                                    value="{{ $tag->tagid }}"
                                    id="tag_{{ $tag->tagid }}"
                                    >
                                    <label class="form-check-label" for="tag_{{ $tag->tagid }}">
                                    #{{ $tag->tag_name }}
                                    </label>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>    
                    
                    <div class="mb-3">
                        <label for="quillEditor" class="form-label ">Body</label>

                        <div id="quillEditor" style="min-height: 180px;"></div>

                        <input
                            type="hidden"
                            id="bodyInput"
                            name="Body"
                            value="{{ old('Body', $entry->body ?? '') }}"
                            required
                        >
                    </div>


                    <button type="submit" class="btn" style="color:white; background-color:#2e2e2e">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection