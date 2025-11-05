@extends('layouts.admindashboard')

@section('content')
<div class="container">
    <h2>Types of Users</h2>
    <p class="text-muted">View all users categorized by their roles.</p>

    <table class="table table-bordered table-hover mt-4">
        <thead class="table-success">
            <tr>
                <th>Role</th>
                <th>Total Users</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($roles as $role)
                <tr>
                    <td>{{ ucfirst(str_replace('_', ' ', $role)) }}</td>
                    <td>{{ $roleCounts[$role] }}</td>
                    <td>
                        <a href="{{ route('admin.typesofusers.show', $role) }}" class="btn btn-sm btn-primary">
                            View Users
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
