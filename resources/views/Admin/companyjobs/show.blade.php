@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>{{ $company->company_name }} - Jobs</h4>
        <div>
            <a href="{{ route('admin.companyjobs.single.export.excel', $company->id) }}" class="btn btn-outline-success">
                Excel
            </a>
            <a href="{{ route('admin.companyjobs.single.export.pdf', $company->id) }}" class="btn btn-outline-danger">
                PDF
            </a>
            <a href="{{ route('admin.companyjobs.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card mb-4 p-3 shadow-sm">
        <div class="row">
            <div class="col-md-6">
                <strong>Company:</strong> {{ $company->company_name }} <br>
                <strong>Email:</strong> {{ $company->email }} <br>
                <strong>Phone:</strong> {{ $company->phone }}
            </div>
            <div class="col-md-6">
                <strong>Industry:</strong> {{ $company->industry }} <br>
                <strong>Location:</strong> {{ $company->location }} <br>
                <strong>Total Jobs:</strong> {{ $jobs->count() }}
            </div>
        </div>
    </div>

    @if($jobs->count() > 0)
        <table class="table table-bordered table-striped align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Job Title</th>
                    <th>Type</th>
                    <th>Location</th>
                    <th>Salary Range</th>
                    <th>Deadline</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jobs as $key => $job)
                    <tr>
                        <td>{{ $key + 1 }}</td>
                        <td>{{ $job->job_title }}</td>
                        <td>{{ ucfirst($job->job_type) }}</td>
                        <td>{{ $job->location }}</td>
                        <td>{{ $job->salary_range ?? 'N/A' }}</td>
                        <td>{{ $job->deadline ?? 'N/A' }}</td>
                        <td>{{ ucfirst($job->status ?? 'pending') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $jobs->links() }}
    @else
        <div class="alert alert-info">No jobs found for this company.</div>
    @endif
</div>
@endsection
