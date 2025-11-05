@extends('layouts.dashboard')

@section('title', 'Available Jobs')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">My Saved Jobs</h4>

    @if ($savedJobs->count() > 0)
        <div class="row">
            @foreach ($savedJobs as $saved)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $saved->job_title }}</h5>
                            <p class="text-muted mb-1">{{ $saved->company_name }}</p>
                            <p class="text-secondary small mb-1">
                                {{ $saved->location }} • {{ $saved->posted_time }}
                            </p>
                          
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $savedJobs->links() }}
        </div>
    @else
        <p class="text-center text-muted mt-5">You haven’t saved any jobs yet.</p>
    @endif
</div>
@endsection
