@extends('layouts.app')

@section('title', $job->job_title)

@section('content')

<style>
  :root {
    --main-blue: #1A73E8;
    --blueblack: #0B1E33;
    --light-bg: #f8f9fb;
  }

  body {
    background-color: var(--light-bg);
  }

  .job-card {
    border: none;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
    transition: all 0.3s ease-in-out;
  }

  .job-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
  }

  .job-header h3 {
    color: var(--blueblack);
    font-weight: 700;
  }

  .job-header p {
    color: #6c757d;
    font-size: 0.95rem;
  }

  .job-info strong {
    color: var(--blueblack);
  }

  .job-info {
    color: #333;
  }

  .section-title {
    color: var(--main-blue);
    font-weight: 600;
    border-left: 4px solid var(--main-blue);
    padding-left: 10px;
    margin-top: 30px;
  }

  .btn-blue {
    background-color: var(--main-blue);
    color: #fff;
    border: none;
    transition: 0.3s;
    font-weight: 600;
  }

  .btn-blue:hover {
    background-color: #0d5acb;
    color: #fff;
  }

  .btn-outline-blue {
    border: 1.5px solid var(--main-blue);
    color: var(--main-blue);
    transition: 0.3s;
    font-weight: 600;
  }

  .btn-outline-blue:hover {
    background-color: var(--main-blue);
    color: #fff;
  }

  .company-logo {
    width: 70px;
    height: 70px;
    object-fit: cover;
    border: 3px solid var(--main-blue);
  }

  ul li {
    line-height: 1.7;
  }
</style>

<div class="container py-5">
  @if ($errors->any())
  <div class="alert alert-danger rounded-3">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
      <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
  @endif

  @if(session('success'))
  <div class="alert alert-success rounded-3">{{ session('success') }}</div>
  @endif

  <div class="card job-card p-4">
    <div class="card-body">
      <div class="d-flex align-items-center mb-4 job-header">
        @if ($job->company_logo)
        <img src="{{ asset('storage/' . $job->company_logo) }}" alt="{{ $job->company_name }}" class="me-3 rounded-circle company-logo">
        @endif
        <div>
          <h3 class="mb-1">{{ $job->job_title }}</h3>
          <p class="mb-0">{{ $job->company_name }}</p>
        </div>
      </div>

      <div class="row mb-3 job-info">
        <div class="col-md-4 mb-2">
          <strong>Location:</strong> {{ $job->location }}
        </div>
        <div class="col-md-4 mb-2">
          <strong>Category:</strong> {{ $job->category->name ?? 'N/A' }}
        </div>
        <div class="col-md-4 mb-2">
          <strong>Industry:</strong> {{ $job->industry->name ?? 'N/A' }}
        </div>
      </div>

      <div class="row mb-3 job-info">
        <div class="col-md-4 mb-2">
          <strong>Job Type:</strong> {{ ucfirst($job->job_type) }}
        </div>
        <div class="col-md-4 mb-2">
          <strong>Salary Range:</strong> {{ $job->salary_range ?? 'Negotiable' }}
        </div>
        <div class="col-md-4 mb-2">
          <strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}
        </div>
      </div>

      <hr>

      <h5 class="section-title">Job Description</h5>
      <p>{!! nl2br(e($job->job_description)) !!}</p>

      @if(!empty($job->role_description))
      <h5 class="section-title">Role Description</h5>
      <ul>
        @foreach($job->role_description as $role)
        <li>{{ $role }}</li>
        @endforeach
      </ul>
      @endif

      @if(!empty($job->qualifications))
      <h5 class="section-title">Qualifications</h5>
      <ul>
        @foreach($job->qualifications as $qual)
        <li>{{ $qual }}</li>
        @endforeach
      </ul>
      @endif

      @if(!empty($job->requirements))
      <h5 class="section-title">Requirements</h5>
      <ul>
        @foreach($job->requirements as $req)
        <li>{{ $req }}</li>
        @endforeach
      </ul>
      @endif

      <hr>

      <div class="mt-4 d-flex justify-content-between flex-wrap gap-3">
        <form action="{{ route('jobseeker.jobs.apply', $job->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-blue px-4 py-2 rounded-pill">
            <i class="bi bi-send"></i> Apply Now
          </button>
        </form>

        <form action="{{ route('jobseeker.jobs.save', $job->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn btn-outline-blue px-4 py-2 rounded-pill">
            <i class="bi bi-bookmark"></i> Save Job
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection
