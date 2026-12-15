@extends('finals.main')
@section('title', 'Edit User')
@section('content')
<div class="container">
    <div class="row">
        <div class="mb-3">
            
        <h1>Edit User</h1>

        @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{$error}}</div>
        @endforeach

            <form method="POST" action="{{route('edit', $author->id)}}">
                @csrf
                @method('PUT')
                        <label>Name</label>
                        <input type="text" name="Name" class="form-control mb-3" value="{{old('Name', $author->name)}}" placeholder="Name" required>
                        
                        <label>Email</label>
                        <input type="email" name="Email" class="form-control mb-3" value="{{old('Email', $author->email)}}" placeholder="Email" required>

                        <label>Status</label>
                        <select class="form-select" name="Status" required>
                            @foreach($statuses as $status)
                            @php $statusKey = $status->status_id ?? $status->id; @endphp
                            <option value="{{ $statusKey }}" {{ (string) old('Status', $author->status_id) === (string) $statusKey ? 'selected' : '' }}>
                            {{ $status->display_name }}
                            </option>
                            @endforeach
                        </select>

                <div class="col">
                <button type="submit" class="btn btn-primary mt-3">Save Changes</button>

                <a href="{{url()->previous()}}" class="btn mt-3">Cancel</a>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection
