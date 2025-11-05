@extends('layouts.dashboard')

@section('title', 'Available Jobs')

@section('content')
<style>
    /* ===== Styling for the Job Page ===== */
    body {
        background-color: #f8f9fa;
    }

    h4 {
        color: #0a1f44;
        font-weight: 700;
    }

    .filter-card {
        background: linear-gradient(135deg,rgb(12, 51, 119) 10%,rgb(15, 75, 186) 90%);
        color: white;
        border: none;
    }

    .filter-card .form-label {
        color: #dcdcdc;
    }

    .filter-card .form-control, .filter-card .form-select {
        background-color: rgba(255, 255, 255, 0.9);
        border: none;
        color: #0a1f44;
        font-weight: 500;
    }

    .filter-card .btn-primary {
        background-color: #007bff;
        border: none;
        font-weight: 600;
        transition: 0.3s;
    }

    .filter-card .btn-primary:hover {
        background-color: #0056b3;
    }

    .filter-card .btn-secondary {
        background-color: #6c757d;
        border: none;
        font-weight: 600;
    }

    /* ===== Job Cards ===== */
    .job-card {
        border: none;
        border-radius: 12px;
        background: #fff;
        box-shadow: 0 4px 10px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
        height: 100%;
    }

    .job-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.15);
    }

    .job-header {
        background: linear-gradient(135deg, #0a1f44, #007bff);
        color: white;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
        padding: 15px;
    }

    .job-header h6 {
        margin-bottom: 0;
        font-weight: 700;
        font-size: 1rem;
    }

    .job-header small {
        font-size: 0.85rem;
        color: #e0e0e0;
    }

    .job-body {
        padding: 20px;
    }

    .job-body p {
        margin-bottom: 8px;
        font-size: 0.9rem;
    }

    .view-btn {
        background: #0a1f44;
        color: white;
        font-weight: 600;
        border-radius: 25px;
        padding: 6px 20px;
        transition: 0.3s;
    }

    .view-btn:hover {
        background: #007bff;
        color: white;
    }

</style>

<div class="container py-4">
    <h4 class="fw-bold mb-3">Available Job Listings</h4>

    {{-- Filter Form --}}
    <form action="{{ route('jobseeker.jobs.index') }}" method="GET" class="card filter-card card-body shadow-sm mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-3">
                <label class="form-label">Keyword</label>
                <input type="text" name="keyword" value="{{ $filters['keyword'] ?? '' }}" class="form-control" placeholder="Job title or company">
            </div>

            <div class="col-md-2">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select">
                    <option value="">All</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Location</label>
                <input type="text" name="location" value="{{ $filters['location'] ?? '' }}" class="form-control" placeholder="City or region">
            </div>

          
  <!-- Job Type -->
  <div class="col-md-3">
          <label class="form-label">Job Type</label>
          <select name="job_type" class="form-select">
            <option value="">All</option>
            <option value="full_time" {{ ($filters['job_type'] ?? '') == 'full_time' ? 'selected' : '' }}>Full-Time</option>
            <option value="part_time" {{ ($filters['job_type'] ?? '') == 'part_time' ? 'selected' : '' }}>Part-Time</option>
            <option value="contract" {{ ($filters['job_type'] ?? '') == 'contract' ? 'selected' : '' }}>Contract</option>
            <option value="internship" {{ ($filters['job_type'] ?? '') == 'internship' ? 'selected' : '' }}>Internship</option>
            <option value="remote" {{ ($filters['job_type'] ?? '') == 'remote' ? 'selected' : '' }}>Remote</option>
          </select>
        </div>
            <div class="col-md-2">
                <label class="form-label">Deadline Before</label>
                <input type="date" name="deadline" value="{{ $filters['deadline'] ?? '' }}" class="form-control">
            </div>

            <div class="col-md-12 d-flex gap-2 mt-3">
                <button class="btn btn-primary flex-fill">Search</button>
                <a href="{{ route('jobseeker.jobs.index') }}" class="btn btn-secondary flex-fill">Clear</a>
            </div>
        </div>
    </form>

    {{-- Job Listings --}}
    @if ($jobs->count() > 0)
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            @foreach ($jobs as $job)
                <div class="col">
                    <div class="card job-card h-100">
                        <div class="job-header d-flex align-items-center gap-2">
                            @if ($job->company_logo)
                                <img src="{{ asset('storage/' . $job->company_logo) }}" alt="Logo" class="rounded-circle" style="width: 40px; height: 40px; object-fit: cover;">
                            @endif
                            <div>
                                <h6>{{ $job->job_title }}</h6>
                                <small>{{ $job->company_name }}</small>
                            </div>
                        </div>

                        <div class="job-body">
                            <p><i class="bi bi-geo-alt text-primary"></i> {{ $job->location }}</p>
                            <p><i class="bi bi-cash-stack text-success"></i> {{ $job->salary_range ?? 'Negotiable' }}</p>
                            <p class="text-muted small">Posted {{ $job->posted_time }}</p>

                            <a href="{{ route('jobseeker.jobs.show', $job->id) }}" class="btn view-btn mt-2">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach   
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $jobs->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <h5 class="text-muted">No jobs found matching your filters.</h5>
        </div>
    @endif
</div>
@endsection
