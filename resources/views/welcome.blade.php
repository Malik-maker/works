@extends('layouts.app')

@section('content')

<div id="carouselExampleFade" class="carousel carousel-fade" data-bs-ride="carousel">
  <style>
    /* === General Carousel Styling === */
    #carouselExampleFade {
      position: relative;
      overflow: hidden;
    }

    #carouselExampleFade .carousel-item {
      position: relative;
    }

    /* === Image Styling === */
    #carouselExampleFade .carousel-item img {
      height: 70vh;
      object-fit: cover;
      filter: brightness(55%);
      transition: opacity 1s ease-in-out;
    }

    /* === Dark Overlay === */
    #carouselExampleFade .carousel-item::after {
      content: "";
      position: absolute;
      inset: 0;
      background: rgba(0, 0, 0, 0.45);
      z-index: 1;
    }

    /* === Caption Styling === */
    #carouselExampleFade .carousel-caption {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      text-align: center;
      color: #ffffff;
      z-index: 2;
      width: 90%;
    }

    #carouselExampleFade .carousel-caption h5 {
      font-size: 2.8rem;
      font-weight: 800;
      color: #ffffff;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.5);
      margin-bottom: 1rem;
    }

    #carouselExampleFade .carousel-caption p {
      font-size: 1.2rem;
      color: #f0f0f0;
      margin-bottom: 2rem;
    }

    /* === Buttons === */
    .carousel-btn {
      display: inline-block;
      padding: 14px 35px;
      border-radius: 10px;
      font-weight: 600;
      font-size: 1rem;
      letter-spacing: 0.5px;
      text-transform: uppercase;
      transition: all 0.3s ease;
      margin: 0 10px;
    }

    .btn-find {
      background: linear-gradient(to right, #0b3d91, #1e90ff);
      color: #ffffff;
      border: none;
    }

    .btn-find:hover {
      background: linear-gradient(to right, #0046ad, #0093e9);
      transform: translateY(-3px);
    }

    .btn-upload {
      background: transparent;
      color: #ffffff;
      border: 2px solid #ffffff;
    }

    .btn-upload:hover {
      background: #ffffff;
      color: #0b3d91;
      transform: translateY(-3px);
    }

    /* === Prev/Next Controls === */
    .carousel-control-prev,
    .carousel-control-next {
      width: 6%;
      z-index: 3;
    }

    .carousel-control-prev-icon,
    .carousel-control-next-icon {
      background-color: rgba(11, 61, 145, 0.9);
      border-radius: 50%;
      padding: 25px;
      background-size: 60%;
      transition: background-color 0.3s ease, transform 0.2s ease;
    }

    .carousel-control-prev:hover .carousel-control-prev-icon,
    .carousel-control-next:hover .carousel-control-next-icon {
      background-color: rgba(30, 144, 255, 1);
      transform: scale(1.1);
    }

    /* === Indicators === */
    .carousel-indicators [data-bs-target] {
      background-color: #ffffff;
      opacity: 0.6;
    }

    .carousel-indicators .active {
      background-color: #1e90ff;
      opacity: 1;
    }

    /* === Responsive === */
    @media (max-width: 768px) {
      #carouselExampleFade .carousel-item img {
        height: 60vh;
      }

      #carouselExampleFade .carousel-caption h5 {
        font-size: 1.9rem;
      }

      #carouselExampleFade .carousel-caption p {
        font-size: 1rem;
      }

      .carousel-btn {
        padding: 10px 22px;
        font-size: 0.9rem;
        margin: 5px 6px;
      }

      .carousel-control-prev,
      .carousel-control-next {
        width: 12%;
      }
    }
  </style>

  <!-- Indicators -->
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleFade" data-bs-slide-to="1" aria-label="Slide 2"></button>
  </div>

  <!-- Slides -->
  <div class="carousel-inner">
    <div class="carousel-item active" data-bs-interval="5000">
      <img src="{{ asset('images/web/carousel-1.jpg') }}" class="d-block w-100" alt="First slide">
      <div class="carousel-caption">
        <h5>Find Your Dream Job Today</h5>
        <p>Discover top career opportunities tailored to your skills and passion.</p>
        <div>
          <a href="" class="carousel-btn btn-find">Find a Job</a>
          <a href="" class="carousel-btn btn-upload">Upload Job</a>
        </div>
      </div>
    </div>

    <div class="carousel-item" data-bs-interval="5000">
      <img src="{{ asset('images/web/carousel-2.jpg') }}" class="d-block w-100" alt="Second slide">
      <div class="carousel-caption">
        <h5>Connect Talent With Opportunity</h5>
        <p>Employers and job seekers meet here — start your success journey now.</p>
        <div>
          <a href="" class="carousel-btn btn-find">Find a Job</a>
          <a href="" class="carousel-btn btn-upload">Upload Job</a>
        </div>
      </div>
    </div>
  </div>

  <!-- Controls -->
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>

  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


     <!-- Search Start -->
<!-- Search Section -->
<div class="container-fluid search-section mb-5" data-wow-delay="0.1s">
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
          <a href="{{ route('homepage') }}" class="btn btn-clear w-100">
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
    <div class="buttons align-items-center">
    <a class="btn btn-primary py-3 px-5 rounded-pill mt-4 text-white  " href="{{ route('jobcategories') }}">
        Browse More Job Categories
      </a>
      </div>
   </div>
</div>
<!-- Category End -->

<!-- Add Font Awesome if not already included -->
<link
  href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"
  rel="stylesheet"
/>


<!-- About Start -->
<div class="container-xxl py-5" >
    <div class="container">
      <div class="row g-5 align-items-center">
        <!-- Image Grid -->
        <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
          <div class="row g-0 about-bg rounded overflow-hidden shadow-sm border border-2 border-primary bg-white">
            <div class="col-6 text-start">
              <img class="img-fluid w-100"  src="{{ asset('images/web/about-1.jpg') }}" alt="About Image 1">
            </div>
            <div class="col-6 text-start">
              <img class="img-fluid"  src="{{ asset('images/web/about-2.jpg') }}" style="width: 85%; margin-top: 15%;" alt="About Image 2">
            </div>
            <div class="col-6 text-end">
              <img class="img-fluid"  src="{{ asset('images/web/about-3.jpg') }}" style="width: 85%;" alt="About Image 3">
            </div>
            <div class="col-6 text-end">
              <img class="img-fluid w-100"  src="{{ asset('images/web/about-4.jpg') }}" alt="About Image 4">
            </div>
          </div>
        </div>
  
        <!-- Text Content -->
        <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.4s">
          <h1 class="mb-4 fw-bold text-primary">We Help You Get the Best Job and Find Great Talent</h1>
          <p class="mb-4 text-muted fs-5">
            We connect job seekers and employers in a modern, efficient way. Our platform ensures that both talent
            and opportunity meet seamlessly, empowering you to grow, hire, and achieve more.
          </p>
  
          <div class="mb-4">
            <p class="mb-2"><i class="fa fa-check text-primary me-3"></i>Trusted by top companies and professionals</p>
            <p class="mb-2"><i class="fa fa-check text-primary me-3"></i>Quick and easy job application process</p>
            <p class="mb-2"><i class="fa fa-check text-primary me-3"></i>Verified job listings and secure profiles</p>
          </div>
  
          <a class="btn btn-primary py-3 px-5 rounded-pill text-white shadow-sm" href="">
            Read More
          </a>
        </div>
      </div>
    </div>
  </div>
  <!-- About End -->
  
  <style>
    .text-primary {
      color: #007BFF !important;
    }
  
    .btn-primary {
      background-color: #007BFF !important;
      border-color: #007BFF !important;
      transition: all 0.3s ease;
    }
  
    .btn-primary:hover {
      background-color: #0056b3 !important;
      transform: translateY(-2px);
    }
  
    .border-primary {
      border-color: #007BFF !important;
    }
  
    .about-bg img {
      transition: transform 0.4s ease, box-shadow 0.4s ease;
    }
  
    .about-bg img:hover {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 123, 255, 0.25);
    }
  
    .wow {
      visibility: visible !important;
    }
  </style>

     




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




<!-- Testimonial Start -->
<div class="container-xxl py-5" style="background-color: #E6F0FF;">
  <div class="container">
    <h1 class="text-center mb-5 fw-bold text-primary">Our Clients Say!!!</h1>

    <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
      <div class="carousel-inner">

        <!-- Testimonial 1 -->
        <div class="carousel-item active">
          <div class="testimonial-item rounded p-4 shadow-sm mx-auto" style="max-width: 700px;">
            <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
            <p class="text-muted">
              Dolor et eos labore, stet justo sed est sed. Diam sed sed dolor stet amet eirmod eos labore diam.
            </p>
            <div class="d-flex align-items-center mt-4">
              <img class="img-fluid flex-shrink-0 rounded-circle border border-2 border-primary"
                   src="img/testimonial-1.jpg" style="width: 60px; height: 60px;">
              <div class="ps-3">
                <h5 class="mb-1 text-primary fw-semibold">Client Name</h5>
                <small class="text-muted">Profession</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 2 -->
        <div class="carousel-item">
          <div class="testimonial-item rounded p-4 shadow-sm mx-auto" style="max-width: 700px;">
            <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
            <p class="text-muted">
              Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque laudantium.
            </p>
            <div class="d-flex align-items-center mt-4">
              <img class="img-fluid flex-shrink-0 rounded-circle border border-2 border-primary"
                   src="img/testimonial-2.jpg" style="width: 60px; height: 60px;">
              <div class="ps-3">
                <h5 class="mb-1 text-primary fw-semibold">Client Name</h5>
                <small class="text-muted">Profession</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 3 -->
        <div class="carousel-item">
          <div class="testimonial-item rounded p-4 shadow-sm mx-auto" style="max-width: 700px;">
            <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
            <p class="text-muted">
              At vero eos et accusamus et iusto odio dignissimos ducimus qui blanditiis praesentium voluptatum.
            </p>
            <div class="d-flex align-items-center mt-4">
              <img class="img-fluid flex-shrink-0 rounded-circle border border-2 border-primary"
                   src="img/testimonial-3.jpg" style="width: 60px; height: 60px;">
              <div class="ps-3">
                <h5 class="mb-1 text-primary fw-semibold">Client Name</h5>
                <small class="text-muted">Profession</small>
              </div>
            </div>
          </div>
        </div>

        <!-- Testimonial 4 -->
        <div class="carousel-item">
          <div class="testimonial-item rounded p-4 shadow-sm mx-auto" style="max-width: 700px;">
            <i class="fa fa-quote-left fa-2x text-primary mb-3"></i>
            <p class="text-muted">
              Nemo enim ipsam voluptatem quia voluptas sit aspernatur aut odit aut fugit sed quia consequuntur magni.
            </p>
            <div class="d-flex align-items-center mt-4">
              <img class="img-fluid flex-shrink-0 rounded-circle border border-2 border-primary"
                   src="img/testimonial-4.jpg" style="width: 60px; height: 60px;">
              <div class="ps-3">
                <h5 class="mb-1 text-primary fw-semibold">Client Name</h5>
                <small class="text-muted">Profession</small>
              </div>
            </div>
          </div>
        </div>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-primary rounded-circle p-3" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-primary rounded-circle p-3" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>

      <!-- Indicators -->
      <div class="carousel-indicators mt-4">
        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="0" class="active"
                aria-current="true" aria-label="Slide 1"></button>
        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="1"
                aria-label="Slide 2"></button>
        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="2"
                aria-label="Slide 3"></button>
        <button type="button" data-bs-target="#testimonialCarousel" data-bs-slide-to="3"
                aria-label="Slide 4"></button>
      </div>
    </div>
  </div>
</div>
<!-- Testimonial End -->

<style>
  /* Override card background */
  .testimonial-item {
    background-color: #F0F8FF !important; /* Soft light blue */
    transition: transform 0.4s ease, box-shadow 0.4s ease;
  }

  .testimonial-item:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0, 123, 255, 0.15);
  }

  .carousel-control-prev-icon,
  .carousel-control-next-icon {
    background-size: 40%, 40%;
  }

  .carousel-indicators [data-bs-target] {
    background-color: #007BFF;
  }

  .text-primary {
    color: #007BFF !important;
  }

  .bg-primary {
    background-color: #007BFF !important;
  }
</style>

        
        @endsection