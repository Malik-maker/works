@extends('layouts.app')

@section('content')

<!-- ======= PAGE STYLE ======= -->
<style>
  /* === COLORS === */
  .text-blue { color: #1A73E8 !important; }
  .text-blueblack { color: #0B1E33 !important; }

  /* === GRADIENT HEADER === */
  .category-header {
    background: linear-gradient(135deg, #0B1E33, #1A73E8);
    color: #fff;
    padding: 80px 0;
    text-align: center;
    border-radius: 16px;
    margin-bottom: 50px;
    box-shadow: 0 10px 25px rgba(26,115,232,0.25);
    position: relative;
    overflow: hidden;
  }

  .category-header::after {
    content: "";
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.15), transparent 70%);
    opacity: 0.6;
  }

  .category-header h2 {
    font-weight: 700;
    font-size: 2.3rem;
    letter-spacing: 0.5px;
  }

  .category-header p {
    opacity: 0.9;
    margin-top: 10px;
    font-size: 1.1rem;
  }

  /* === JOB CARD === */
  .job-card {
    background: #fff;
    border: none;
    border-radius: 16px;
    transition: all 0.35s ease;
    box-shadow: 0 5px 20px rgba(11,30,51,0.08);
    height: 100%;
  }

  .job-card:hover {
    transform: translateY(-7px);
    box-shadow: 0 10px 35px rgba(26,115,232,0.2);
  }

  .job-card .card-body {
    padding: 1.6rem;
  }

  .job-card h5 {
    font-weight: 700;
    color: #0B1E33;
  }

  .job-card p {
    margin-bottom: 0.4rem;
  }

  .job-card .deadline {
    font-size: 0.9rem;
    color: #6b7280;
  }

  /* === BUTTON === */
  .btn-blue {
    background: linear-gradient(135deg, #0B1E33, #1A73E8);
    color: #fff !important;
    border: none;
    border-radius: 25px;
    padding: 8px 18px;
    font-weight: 600;
    font-size: 0.9rem;
    transition: all 0.3s ease;
  }

  .btn-blue:hover {
    background: linear-gradient(135deg, #1A73E8, #0B1E33);
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(26,115,232,0.25);
  }

  /* === ICONS === */
  .icon-blue {
    color: #1A73E8;
    margin-right: 6px;
  }

  /* === PAGINATION === */
  .pagination {
    justify-content: center;
  }

  .pagination .page-link {
    color: #1A73E8;
    border: 1px solid #d7e6ff;
    border-radius: 6px;
    margin: 0 3px;
  }

  .pagination .page-link:hover {
    background: #E9F2FF;
    border-color: #1A73E8;
  }

  .pagination .active .page-link {
    background: #1A73E8;
    border-color: #1A73E8;
    color: #fff;
  }

  /* === EMPTY STATE === */
  .empty-state {
    text-align: center;
    color: #6b7280;
    padding: 80px 0;
  }

  .empty-state i {
    color: #1A73E8;
    opacity: 0.5;
  }

  /* === ANIMATION === */
  .fade-up {
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease;
  }
  .fade-up.show {
    opacity: 1;
    transform: translateY(0);
  }
</style>

<!-- ======= PAGE CONTENT ======= -->
<div class="container mt-5">

  <!-- HEADER -->
  <div class="category-header mb-5 fade-up">
    <h2 class="text-white">{{ $category->name }} Jobs</h2>
    <p>Explore the latest opportunities and discover your next great career move.</p>
  </div>

  <!-- JOB LIST -->
  <div class="row fade-up">
    @forelse($jobs as $job)
      <div class="col-md-6 col-lg-4 mb-4">
        <div class="card job-card h-100">
          <div class="card-body">
            <h5 class="">{{ $job->job_title }}</h5>
            <p class="text-muted mb-1"><i class="fa fa-building icon-blue"></i>{{ $job->company_name }}</p>
            <p class="text-muted mb-1"><i class="fa fa-map-marker-alt icon-blue"></i>{{ $job->location }}</p>
            <p class="deadline mb-3"><i class="fa fa-clock icon-blue"></i> Deadline: {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}</p>
            <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-blue">View Details</a>
          </div>
        </div>
      </div>
    @empty
      <div class="empty-state">
        <i class="fa fa-briefcase fa-3x mb-3"></i>
        <p>No jobs available in this category right now.</p>
      </div>
    @endforelse
  </div>

  <!-- PAGINATION -->
  <div class="mt-4 fade-up">
    {{ $jobs->links() }}
  </div>
</div>

<!-- === ANIMATION SCRIPT === -->
<script>
document.addEventListener("DOMContentLoaded", function() {
  const elements = document.querySelectorAll(".fade-up");
  const observer = new IntersectionObserver(entries => {
    entries.forEach(entry => {
      if (entry.isIntersecting) entry.target.classList.add("show");
    });
  }, { threshold: 0.2 });
  elements.forEach(el => observer.observe(el));
});
</script>

@endsection
