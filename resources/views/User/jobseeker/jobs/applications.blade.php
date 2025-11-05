@extends('layouts.dashboard')

@section('title', 'Available Jobs')

@section('content')
<div class="container py-4">
    <h4 class="fw-bold mb-4">Jobs You Applied For</h4>

    @if ($applications->count() > 0)
        <div class="row">
            @foreach ($applications as $app)
                <div class="col-md-6 mb-4">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $app->job_title }}</h5>
                            <p class="text-muted mb-1">{{ $job->company_name ?? 'hhh' }}</p>
                           
                           
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $applications->links() }}
        </div>
    @else
        <p class="text-center text-muted mt-5">You haven’t applied for any jobs yet.</p>
    @endif
</div>
@endsection