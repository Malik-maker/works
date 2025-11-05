@extends('layouts.app')

@section('content')

     <!-- Search Start -->
<!-- Search Section -->
<div class="container-fluid search-section " data-wow-delay="0.1s">
  <div class="container">
    <form method="GET" action="{{ route('jobvacancies') }}">
      <div class="row g-3 align-items-end">

        <!-- Keyword -->
        <div class="col-lg-2 col-md-6">
          <label class="form-label text-light fw-semibold">Keyword</label>
          <div class="input-group">
            <i class="fa fa-search input-icon"></i>
            <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="Keyword">
          </div>
        </div>

        <!-- Category -->
        <div class="col-lg-2 col-md-6">
          <label class="form-label text-light fw-semibold">Category</label>
          <div class="input-group">
            <i class="fa fa-briefcase input-icon"></i>
            <select name="category" class="form-select">
              <option value="">Select Category</option>
              @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? '') == $category->id ? 'selected' : '' }}>
                  {{ $category->name }}
                </option>
              @endforeach
            </select>
          </div>
        </div>

        <!-- Location -->
        <div class="col-lg-2 col-md-6">
          <label class="form-label text-light fw-semibold">Location</label>
          <div class="input-group">
            <i class="fa fa-map-marker-alt input-icon"></i>
            <select name="location" class="form-select">
              <option value="">Location</option>
              <option value="Accra" {{ request('location') == 'Accra' ? 'selected' : '' }}>Accra</option>
              <option value="Kumasi" {{ request('location') == 'Kumasi' ? 'selected' : '' }}>Kumasi</option>
              <option value="Takoradi" {{ request('location') == 'Takoradi' ? 'selected' : '' }}>Takoradi</option>
            </select>
          </div>
        </div>

        <!-- Job Type -->
        <div class="col-lg-2 col-md-6">
          <label class="form-label text-light fw-semibold">Job Type</label>
          <select name="job_type" class="form-select">
            <option value="">All</option>
            <option value="full_time" {{ ($filters['job_type'] ?? '') == 'full_time' ? 'selected' : '' }}>Full-Time</option>
            <option value="part_time" {{ ($filters['job_type'] ?? '') == 'part_time' ? 'selected' : '' }}>Part-Time</option>
            <option value="contract" {{ ($filters['job_type'] ?? '') == 'contract' ? 'selected' : '' }}>Contract</option>
            <option value="internship" {{ ($filters['job_type'] ?? '') == 'internship' ? 'selected' : '' }}>Internship</option>
            <option value="remote" {{ ($filters['job_type'] ?? '') == 'remote' ? 'selected' : '' }}>Remote</option>
          </select>
        </div>

        <!-- Deadline -->
        <div class="col-lg-2 col-md-6">
          <label class="form-label text-light fw-semibold">Deadline Before</label>
          <input type="date" name="deadline" value="{{ $filters['deadline'] ?? '' }}" class="form-control">
        </div>

        <!-- Buttons -->
        <div class="col-lg-2 col-md-6 d-flex gap-2">
          <button type="submit" class="btn btn-search w-100">
            <i class="fa fa-search me-2"></i> 
          </button>
          <a href="{{ route('jobvacancies') }}" class="btn btn-clear w-100">
          <i class="fa fa-sync mt-2"></i></i> Clear
          </a>
        </div>
      </div>
    </form>
  </div>
</div>


<style>
.search-section {
  background: linear-gradient(135deg, #0b3d91, #1e90ff);
  padding: 40px 20px;
  border-radius: 0 0 20px 20px;
  color: #fff;
  box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  margin-top:75px;
}

/* Input Icons */
.input-group {
  position: relative;
}
.input-icon {
  position: absolute;
  left: 14px;
  top: 50%;
  transform: translateY(-50%);
  color: #0b3d91;
  font-size: 1rem;
}

/* Inputs and Selects */
.form-control,
.form-select {
  height: 48px;
  border-radius: 8px;
  border: none;
  padding-left: 40px;
  font-size: 0.95rem;
  color: #0a192f;
  background-color: #fff;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  transition: all 0.3s ease;
}
.form-control:focus,
.form-select:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(30,144,255,0.3);
}

/* Buttons */
.btn-search {
  height: 48px;
  background: #fff;
  color: #0b3d91;
  font-weight: 600;
  border-radius: 8px;
  transition: all 0.3s ease;
  border: none;
}
.btn-search:hover {
  background: #0a2f6e;
  color: #fff;
  transform: translateY(-2px);
}

.btn-clear {
  height: 48px;
  background: #e8f0ff;
  color: #0b3d91;
  border-radius: 8px;
  font-weight: 600;
  transition: all 0.3s ease;
  border: none;
}
.btn-clear:hover {
  background: #0a2f6e;
  color: #fff;
}

/* Responsive Fixes */
@media (max-width: 992px) {
  .search-section {
    border-radius: 0;
  }
  .search-section .form-label {
    font-size: 0.9rem;
  }
  .search-section .btn-search,
  .search-section .btn-clear {
    font-size: 0.9rem;
  }
}

@media (max-width: 768px) {
  .search-section {
    padding: 25px 10px;
  }
  .search-section .row {
    row-gap: 15px;
  }
}
</style>





     


 <!-- Jobs Start -->
<!-- Jobs Start -->
<div class="container-xxl py-5">
  <div class="container">
    <h1 class="text-center mb-5 fw-bold text-primary wow fadeInUp" data-wow-delay="0.1s">
      Job Listing
    </h1>

    <div class="text-center wow fadeInUp" data-wow-delay="0.3s">
      <!-- Job Listings -->
      @forelse($jobs as $job)
      <div class="job-item shadow-sm p-4 mb-4 rounded-4 job-card-hover border border-light"
           data-link="{{route('jobs.show', $job->id) }}"   >
        <div class="row g-4 align-items-center">
          <div class="col-sm-12 col-md-8 d-flex align-items-center">
            <img class="flex-shrink-0 img-fluid border border-primary rounded-circle"
                 src="{{ $job->company_logo ? asset('storage/' . $job->company_logo) : asset('img/default-logo.jpg') }}"
                 alt="{{ $job->company_name }}"
                 style="width: 80px; height: 80px;">
            <div class="text-start ps-4">
              <h5 class="mb-2 fw-bold text-primary">{{ $job->job_title }}</h5>
              <p class="mb-0 small text-muted">
                <i class="fa fa-map-marker-alt text-primary me-2"></i>{{ $job->location }}
                <i class="far fa-clock text-primary mx-3"></i>{{ ucfirst($job->job_type) }}
                <i class="far fa-money-bill-alt text-primary mx-2"></i>{{ $job->salary_range ?? 'Negotiable' }}
              </p>
            </div>
          </div>
          <div class="col-sm-12 col-md-4 d-flex flex-column align-items-start align-items-md-end justify-content-center">
            <div class="d-flex mb-3">
              <a class="btn btn-outline-primary btn-square me-3 rounded-circle" href="">
                <i class="far fa-heart text-primary"></i>
              </a>
              <a class="btn btn-primary px-4 rounded-pill text-white"  href="{{route('jobs.show', $job->id) }}">
                View Details
              </a>
            </div>
            <small class="text-muted">
              <i class="far fa-calendar-alt text-primary me-2"></i>Date Line: {{ \Carbon\Carbon::parse($job->deadline)->format('d M, Y') }}
            </small>
          </div>
        </div>
      </div>
      @empty
        <p class="text-muted text-center">No jobs found for your search.</p>
      @endforelse
      
      <div class="d-flex justify-content-center mt-4">
            {{ $jobs->links() }}
        </div>
      <a class="btn btn-primary py-3 px-5 rounded-pill mt-4 text-white" href="{{ route('jobvacancies') }}">
        Browse More Jobs
      </a>
    </div>
  </div>
</div>
<!-- Jobs End -->

<!-- Jobs End -->

<!-- Add click handling script -->
<script>
  document.addEventListener("DOMContentLoaded", function() {
    document.querySelectorAll(".job-item").forEach(card => {
      card.addEventListener("click", function(e) {
        // Ignore clicks on buttons or links
        if (e.target.closest("a") || e.target.tagName === "BUTTON") return;
        const link = this.getAttribute("data-link");
        if (link) window.location.href = link;
      });
    });
  });
</script>

<style>
  .text-primary {
    color: #007BFF !important;
  }

  .btn-primary {
    background-color: #007BFF !important;
    border-color: #007BFF !important;
  }

  .btn-outline-primary {
    color: #007BFF !important;
    border-color: #007BFF !important;
  }

  .btn-outline-primary:hover {
    background-color: #007BFF !important;
    color: white !important;
  }

  .job-item {
    transition: all 0.3s ease-in-out;
    cursor: pointer;
  }

  .job-card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 4px 12px rgba(0, 123, 255, 0.2);
    background: linear-gradient(145deg, #f0f7ff, #e5f2ff);
  }

  .job-item:hover h5 {
    color: #0056b3 !important;
  }

  .btn-primary,
  .btn-outline-primary {
    transition: all 0.3s ease-in-out;
  }

  .btn-primary:hover {
    transform: translateY(-2px);
  }
</style>




@endsection


