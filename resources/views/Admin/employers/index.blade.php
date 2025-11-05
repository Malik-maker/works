@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>All Employers</h4>
        <div>
            <a href="{{ route('admin.employers.create') }}" class="btn btn-success">+ Add Employer</a>
            <a href="{{ route('admin.employers.export.excel') }}" class="btn btn-outline-success">Excel</a>
            <a href="{{ route('admin.employers.export.pdf') }}" class="btn btn-outline-danger">PDF</a>
        </div>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search employers..." class="form-control w-50 d-inline">
        <button type="submit" class="btn btn-primary ms-2">Search</button>
    </form>

    <form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <label>From</label>
        <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
    </div>
    <div class="col-md-3">
        <label>To</label>
        <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
    </div>
    <div class="col-md-3 d-flex align-items-end">
        <button type="submit" class="btn btn-primary me-2"><i class="fas fa-search"></i> Filter</button>
        <a href="{{ route('admin.employers.index') }}" class="btn btn-secondary">Reset</a>
    </div>
</form>

<div class="d-flex justify-content-end mb-3">
    <a href="{{ route('admin.employers.export.excel', request()->only(['start_date','end_date'])) }}" class="btn btn-success me-2">
        <i class="fas fa-file-excel"></i> Export Excel
    </a>
    <a href="{{ route('admin.employers.export.pdf', request()->only(['start_date','end_date'])) }}" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Export PDF
    </a>
</div>


    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Company</th>
                <th>Name</th>
                <th>Email</th>
                <th>Industry</th>
                <th>Phone</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employers as $key => $e)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $e->company_name }}</td>
                    <td>{{ $e->name }}</td>
                    <td>{{ $e->email }}</td>
                    <td>{{ $e->industry }}</td>
                    <td>{{ $e->phone }}</td>
                    <td>{{ $e->created_at->format('Y-m-d') }}</td>
                    <td>
    <a href="{{ route('admin.employers.show', $e->id) }}" class="btn btn-sm btn-info">View</a>
    <a href="{{ route('admin.employers.edit', $e->id) }}" class="btn btn-sm btn-primary">Edit</a>
    <form method="POST" action="{{ route('admin.employers.destroy', $e->id) }}" style="display:inline;">
        @csrf @method('DELETE')
        <button type="submit" onclick="return confirm('Delete this employer?')" class="btn btn-sm btn-danger">Delete</button>
    </form>
</td>

                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $employers->links() }}
</div>
@endsection
