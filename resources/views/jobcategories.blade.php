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





     
  
       <!-- Category Start -->
       <div class="container-xxl py-5 category-section">
  <style>
    .category-section {
      background: #f7f9fc;
    }

    .category-section h1 {
      color: #0b3d91;
      font-weight: 700;
      margin-bottom: 3rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .cat-item {
      background: #ffffff;
      border-radius: 15px;
      text-align: center;
      display: block;
      transition: all 0.4s ease;
      box-shadow: 0 5px 15px rgba(11, 61, 145, 0.1);
      position: relative;
      overflow: hidden;
    }

    .cat-item i {
      color: #1e90ff;
      background: rgba(30, 144, 255, 0.1);
      border-radius: 50%;
      padding: 20px;
      margin-bottom: 20px;
      transition: all 0.3s ease;
    }

    .cat-item h6 {
      color: #0b3d91;
      font-weight: 600;
    }

    .cat-item p {
      color: #6c757d;
      font-size: 0.95rem;
    }

    /* Hover Effects */
    .cat-item:hover {
      background: linear-gradient(135deg, #0b3d91, #1e90ff);
      transform: translateY(-8px);
      box-shadow: 0 8px 20px rgba(11, 61, 145, 0.25);
    }

    .cat-item:hover i {
      background: #ffffff;
      color: #0b3d91;
      transform: scale(1.15);
    }

    .cat-item:hover h6,
    .cat-item:hover p {
      color: #ffffff;
    }

    @media (max-width: 768px) {
      .cat-item {
        padding: 25px 15px !important;
      }

      .cat-item i {
        padding: 15px;
        font-size: 1.8rem;
      }

      .category-section h1 {
        font-size: 1.6rem;
      }
    }
  </style>

  <div class="container">
    <h1 class="text-center wow fadeInUp" data-wow-delay="0.1s">
      Explore By Category
    </h1>
    <div class="row g-4">
   

   

  
    @forelse($categories as $category)
  <div class="col-lg-3 col-sm-6 wow fadeInUp" data-wow-delay="0.1s">
    <a class="cat-item p-4" href="{{ route('category.show', $category->id) }}">
      <h6 class="mb-3">{{ $category->name }}</h6>
      <p class="mb-0">{{ $category->posted_jobs_count }} Vacancies</p>
    </a>
  </div>
@empty
  <p class="text-center text-muted">No categories available.</p>
@endforelse


     
    </div>
  </div>
</div>
<!-- Category End -->

<!-- Add Font Awesome if not already included -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  rel="stylesheet"
/>


<!-- Add Font Awesome if not already included -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  rel="stylesheet"
/>



     







@endsection