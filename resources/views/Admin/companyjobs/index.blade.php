@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Companies with Posted Jobs</h4>
        <div>
            <a href="{{ route('admin.companyjobs.export.excel') }}" class="btn btn-outline-success">Excel</a>
            <a href="{{ route('admin.companyjobs.export.pdf') }}" class="btn btn-outline-danger">PDF</a>
        </div>
    </div>

    <form method="GET" class="mb-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search companies..." class="form-control w-50 d-inline">
        <button type="submit" class="btn btn-primary ms-2">Search</button>
    </form>

    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Company</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Industry</th>
                <th>Total Jobs</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($companies as $key => $company)
                <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $company->company_name }}</td>
                    <td>{{ $company->email }}</td>
                    <td>{{ $company->phone }}</td>
                    <td>{{ $company->industry }}</td>
                    <td>{{ $company->posted_jobs_count }}</td>
                    <td>
                        <a href="{{ route('admin.companyjobs.show', $company->id) }}" class="btn btn-sm btn-info">View Jobs</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $companies->links() }}
</div>
@endsection
