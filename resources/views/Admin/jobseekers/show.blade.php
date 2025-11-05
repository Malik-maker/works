@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Job Seeker Profile</h4>
        <div>
            <a href="{{ route('admin.jobseekers.export.single.pdf', $jobseeker->id) }}" class="btn btn-outline-danger">Download PDF</a>
            <a href="{{ route('admin.jobseekers.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>

    <div class="card p-3 shadow-sm">
        <h5>{{ $jobseeker->name }}</h5>
        <p><strong>Email:</strong> {{ $jobseeker->email }}</p>
        <p><strong>Phone:</strong> {{ $jobseeker->phone }}</p>
        <p><strong>Gender:</strong> {{ $jobseeker->gender }}</p>
        <p><strong>Date of Birth:</strong> {{ $jobseeker->date_of_birth }}</p>
        <p><strong>Nationality:</strong> {{ $jobseeker->nationality }}</p>
        <p><strong>Location:</strong> {{ $jobseeker->location }}</p>
        <p><strong>Bio:</strong> {{ $jobseeker->bio ?? 'N/A' }}</p>

        @if($jobseeker->resume)
            <p><strong>Resume:</strong> <a href="{{ asset('storage/'.$jobseeker->resume) }}" target="_blank">View Resume</a></p>
        @endif
    </div>
</div>
@endsection
