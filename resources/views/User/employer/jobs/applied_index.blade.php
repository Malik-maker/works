@extends('layouts.dashboard')
@section('title', 'Applied Jobs')

@section('content')
<div class="container py-4">
  <h4 class="mb-4">Jobs & Application Counts</h4>

  @if($jobs->count())
    <div class="list-group">
      @foreach($jobs as $job)
        <div class="list-group-item d-flex justify-content-between align-items-center">
          <div>
            <h6 class="mb-1">{{ $job->job_title }}</h6>
            <small class="text-muted">{{ $job->company_name ?? '' }}</small>
          </div>

          <div class="text-end">
            <span class="badge bg-primary me-3">{{ $job->applications_count }} applicants</span>
            <a href="{{ route('employer.jobs.applicants', $job->id) }}" class="btn btn-sm btn-outline-primary">
              View Applicants
            </a>
          </div>
        </div>
      @endforeach
    </div>
  @else
    <p class="text-muted">You don't have any posted jobs yet.</p>
  @endif
</div>
@endsection
