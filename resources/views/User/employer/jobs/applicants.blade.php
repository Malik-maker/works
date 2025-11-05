@extends('layouts.dashboard')

@section('title', 'Applicants')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">
        Applicants for <span class="text-primary">{{ $job->job_title }}</span>
    </h4>



    @if ($job->applications->count() > 0)
    <div class="list-group">
        @foreach ($job->applications as $application)
            <div class="list-group-item d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1">{{ $application->user->name ?? 'N/A' }}</h6>
                    <small class="text-muted d-block">{{ $application->user->email ?? 'No email provided' }}</small>

                    @if($application->user->resume)
                        <a href="{{ asset('storage/' . $application->user->resume) }}" 
                           class="btn btn-sm btn-outline-success mt-2" 
                           target="_blank">
                            <i class="bi bi-file-earmark-arrow-down"></i> View Resume
                        </a>
                    @else
                        <span class="text-muted small">No Resume Uploaded</span>
                    @endif
                </div>

                <span class="badge bg-secondary">
                    {{ \Carbon\Carbon::parse($application->applied_at)->diffForHumans() }}
                </span>
            </div>
        @endforeach
    </div>
@else
    <p class="text-center text-muted">No applications yet.</p>
@endif



   
       
</div>
@endsection
