@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>All Job Seekers</h4>
        <div>
            <a href="{{ route('admin.jobseekers.create') }}" class="btn btn-success">+ Add Job Seeker</a>
            <a href="{{ route('admin.jobseekers.export.excel') }}" class="btn btn-outline-success">Excel</a>
            <a href="{{ route('admin.jobseekers.export.pdf') }}" class="btn btn-outline-danger">PDF</a>
        </div>
    </div>

    <form method="GET" class="mb-3 d-flex">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search job seekers..." class="form-control w-50">
        <button type="submit" class="btn btn-primary ms-2">Search</button>
    </form>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Nationality</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jobseekers as $key => $j)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $j->name }}</td>
                    <td>{{ $j->email }}</td>
                    <td>{{ $j->phone }}</td>
                    <td>{{ $j->gender }}</td>
                    <td>{{ $j->nationality }}</td>
                    <td>{{ $j->created_at->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('admin.jobseekers.show', $j->id) }}" class="btn btn-sm btn-info">View</a>
                        <a href="{{ route('admin.jobseekers.edit', $j->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('admin.jobseekers.destroy', $j->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this job seeker?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $jobseekers->links() }}
</div>
@endsection
