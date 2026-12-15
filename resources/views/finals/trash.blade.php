@extends('finals.main')
@section('title', 'Trash')
@section('content')
    <div class="container">
    <div class="row">
    <div class="col-12 gx-0 gx-md-0">

    <h2>Trash</h2>

    {{-- 1. Users --}}
    <h3>Users</h3>
    @forelse ($authors as $info)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <strong>{{ $info->name }}</strong>
                    <small class="text-muted">· deleted {{ $info->deleted_at->diffForHumans() }}</small>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <form action="{{ route('trash.restore', ['type' => 'users', 'id' => $info->id]) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-link bg-transparent text-success p-0">Restore</button>
                    </form>

                    <button type="button" class="btn btn-link bg-transparent text-danger p-0"
                            data-bs-toggle="modal" data-bs-target="#delete-user-{{ $info->id }}">
                        Delete
                    </button>
                </div>
            </div>

            <div class="modal fade" id="delete-user-{{ $info->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" style="max-width: 340px;">
                    <form method="POST"
                        action="{{ route('trash.force', ['type' => 'users', 'id' => $info->id]) }}"
                        class="modal-content">
                        @csrf
                        @method('DELETE')

            <div class="modal-body px-4 py-3 text-start">
                <strong class="d-block mb-1">Delete User?</strong>

                <p class="small text-muted mb-3 text-break">
                    <strong>{{ $info->name }}</strong> will be permanently removed from Trash.
                    This cannot be undone.
                </p>

                <div class="d-flex justify-content-end gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                </div>
            </div>
        </form>
    </div>
</div>
    @empty
        <p class="muted">No deleted users.</p>
    @endforelse


        {{-- 5. Blogs --}}
        <h3 class="mt-4">Blogs</h3>
       @forelse ($entries as $info)
        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
            <div>
                <strong>{{ $info->title }}</strong>
                <small class="text-muted">· by {{ $info->authors?->name ?? 'Unknown author' }}
                · deleted {{ $info->deleted_at->diffForHumans() }}</small>
            </div>
            <div class="d-flex align-items-center gap-3">
                <form action="{{ route('trash.restore', ['type' => 'blogs', 'id' => $info->blog_no]) }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-link bg-transparent text-success p-0">Restore</button>
                </form>

                <button type="button" class="btn btn-link bg-transparent text-danger p-0"
                        data-bs-toggle="modal" data-bs-target="#delete-blog-{{ $info->blog_no }}">
                    Delete
                </button>
            </div>
        </div>
        <div class="modal fade" id="delete-blog-{{ $info->blog_no }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 340px;">
                <form method="POST"
                    action="{{ route('trash.force', ['type' => 'blogs', 'id' => $info->blog_no]) }}"
                    class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body px-4 py-3 text-start">
                        <strong class="d-block mb-1">Delete Blog?</strong>

                        <p class="small text-muted mb-3 text-break">
                            <strong>{{ $info->title }}</strong> will be permanently removed from Trash.
                            This cannot be undone.
                        </p>

                        <div class="d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        @empty
            <p class="text-muted">No deleted blogs.</p>
        @endforelse
    </div>
@endsection