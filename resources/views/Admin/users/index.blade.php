@extends('layouts.admindashboard')

@section('content')
<div class="container">
    <h2 class="mb-3">All Users</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="GET" action="{{ route('admin.user.index') }}" class="mb-3 d-flex">
        <input type="text" name="search" class="form-control me-2" placeholder="Search name, email, role..." value="{{ $search }}">
        <button class="btn btn-primary">Search</button>
    </form>

    <div class="mb-3 text-end">
        <a href="{{ route('admin.user.create') }}" class="btn btn-success">+ Add New User</a>
    </div>

    <table class="table table-bordered table-striped">
        <thead class="table-light">
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Role</th>
                <th width="150">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $key => $user)
                <tr>
                    <td>{{ $users->firstItem() + $key }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->phone ?? '-' }}</td>
                    <td>{{ ucfirst($user->role) }}</td>

                    <td>
    <a href="{{ route('admin.user.show', $user->id) }}" class="btn btn-sm btn-info">View</a>
    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
    <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure to delete this user?');">
        @csrf
        @method('DELETE')
        <button class="btn btn-sm btn-danger">Delete</button>
    </form>
</td>

                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No users found</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
