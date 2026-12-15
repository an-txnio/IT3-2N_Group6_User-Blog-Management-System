@extends('finals.main')
@section('title', 'Authors')
@section('content')
<div class="container">
    <div class="row">
        <div class="col-12 gx-0 gx-md-0">

        <div class="d-flex justify-content-between align-items-center mb-2">
                <h1>Authors</h1>
                <a href="{{route('addUser')}}" class="btn" style= "background-color: #2e2e2e; color:white;">Add Author</a>
        </div>

        @if(session()->has('message'))
        <div class="alert alert-success">
            {{session()->get('message')}}
        </div>
        @endif

        <div class="col">
            <form method="GET" action="{{ route('view') }}">
                <div class="row g-2 align-items-center">
                    <div class="col-12 col-md-4">
                        <input type="search" name="Filter" class="form-control" placeholder="Search name or email" value="{{request('Filter')}}">
                    </div>
                    <div class="col-12 col-md-4">
                        <select class="form-select" name="Status" aria-label="Filter by status">
                            <option value="">All Statuses</option>
                            @foreach($statuses as $StatusOption)
                            @php $filterKey = $StatusOption->status_id ?? $StatusOption->id; @endphp
                            <option value="{{ $filterKey }}" {{ (string) request('Status') === (string) $filterKey ? 'selected' : '' }}>
                            {{ $StatusOption->display_name }}
                            </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-md-4 d-flex gap-2">
                        <button class="btn w-100 text-nowrap" type="submit" style="background-color: #2e2e2e; color: white;">Filter</button>
                        <a href="{{ route('view') }}" class="btn btn-outline-secondary text-nowrap">Reset</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="col">
        <table class="table mt-3">
            <thead>
                <tr>
                <th scope="col">Name</th>
                <th scope="col">Email</th>
                <th scope="col">Status</th>
                <th scope="col">Entries</th>
                <th scope="col"></th>
                <th scope="col"></th>
                </tr>
            </thead>
            <tbody>
                @forelse($add as $info)
                <tr>
                <td scope="row">{{$info->name}}</td>
                <td>{{$info->email}}</td>
                <td>{{$info->statuses?->display_name}}</td>
                <td>{{$info->entries_count}}</td>
                <td><a href="{{route('editUser', $info->id)}}" class="btn btn-primary">Edit</a></td>
                <td><a href="#" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#delete-{{ $info->id }}">Delete</a>
                    <div class="modal fade" id="delete-{{ $info->id }}" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" style="max-width: 230px;">
                            <form method="POST" action="{{ route('author.delete', $info) }}" class="modal-content">
                                @csrf
                                @method('DELETE')

                                <div class="modal-body px-4 py-3 text-start">
                                    <strong>Delete author?</strong>
                                    <p class="small text-muted mb-3 text-break">
                                    {{ $info->name }} will be moved to Trash. You can restore it later.
                                    </p>

                                    <div class="d-flex justify-content-end gap-2">
                                        <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Cancel</button>
                                        <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>                
                </tr>
                @empty
                @endforelse
            </tbody>
        </table>
        </div>

        </div>
    </div>
</div>
@endsection