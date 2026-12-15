@extends('finals.main')
@section('title', 'Add User')
@section('content')
<div class="container">
    <div class="row">

        <h1>Add User</h1>

        @foreach($errors->all() as $error)
        <div class="alert alert-danger">{{$error}}</div>
        @endforeach
        
        @if(session()->has('message'))
        <div class="alert alert-success">
            {{session()->get('message')}}
        </div>
        @endif

        <form method="POST" action="{{route('add')}}">
                @csrf
                <div class="row">
                        <label>Name</label>
                        <input type="text" name="Name" class="form-control mb-3" placeholder="Name" required>

                        <label>Email</label>
                        <input type="email" name="Email" class="form-control mb-3" placeholder="Email" required>

                        <label>Status</label>
                            <select class="form-select" name="Status">
                                @foreach($statuses as $StatusOption)
                                <option value="{{$StatusOption->id}}">{{$StatusOption->display_name}}</option>
                                @endforeach
                            </select>
                </div>

                <button type="submit" class="btn btn-primary mt-3">Submit</button>

            </form>
    </div>
</div>
@endsection