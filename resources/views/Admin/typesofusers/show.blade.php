@extends('layouts.admindashboard')

@section('content')
<div class="container">
    <h2>{{ ucfirst(str_replace('_', ' ', $role)) }} Users</h2>
    <p class="text-muted">Showing all users under the <strong>{{ $role }}</strong> role.</p>

    <form action="{{ route('admin.typesofusers.show', $role) }}" method="GET" class="mb-4">
        <div class="input-group">
            <input type="text" name="search" class="form-control" placeholder="Search by name, email, or phone"
                   value="{{ $search }}">
            <button class="btn btn-success">Search</button>
            <a href="{{ route('admin.typesofusers.show', $role) }}" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>{{ ucfirst(str_replace('_', ' ', $role)) }} Users</h4>
    <div>
        <a href="{{ route('admin.typesofusers.export', $role) }}" class="btn btn-outline-success me-2">
            <i class="fas fa-file-excel"></i> Export Excel
        </a>
        <a href="{{ route('admin.typesofusers.export.pdf', $role) }}" class="btn btn-outline-danger">
            <i class="fas fa-file-pdf"></i> Export PDF
        </a>
    </div>
</div>



    @if($users->count() > 0)
        <table class="table table-striped table-hover">
            <thead class="table-success">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Company</th>
                    <th>Country</th>
                    <th>Date Joined</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                    <tr>
                        <td>{{ $loop->iteration + ($users->currentPage() - 1) * $users->perPage() }}</td>
                        <td>{{ $user->name }}</td>
                        <td>{{ $user->email }}</td>
                        <td>{{ $user->phone ?? 'N/A' }}</td>
                        <td>{{ $user->company_name ?? 'N/A' }}</td>
                        <td>{{ $user->country ?? 'N/A' }}</td>
                        <td>{{ $user->created_at->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-3">
            {{ $users->links() }}
        </div>
    @else
        <div class="alert alert-info">No users found under this role.</div>
    @endif

    <a href="{{ route('admin.typesofusers.index') }}" class="btn btn-secondary mt-3">Back to Roles</a>
</div>
@endsection
