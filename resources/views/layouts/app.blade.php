<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>JobEntry - Job Portal Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="" name="keywords">
    <meta content="" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Inter:wght@700;800&display=swap" rel="stylesheet">
    
    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->

    <link href="{{ asset('css/web/animate/animate.min.css') }}" rel="stylesheet" />  
    <link href="{{ asset('css/web/owlcarousel/assets/owl.carousel.min.css') }}" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <!-- <link href="css/bootstrap.min.css" rel="stylesheet"> -->
    <link href="{{ asset('css/web/bootstrap.min.css') }}" rel="stylesheet" />

    <!-- Template Stylesheet -->
    <link href="{{ asset('css/web/style.css') }}" rel="stylesheet" />
    <!-- <link href="css/style.css" rel="stylesheet"> -->

    <style>

        /* nav styles */
 .btn-login {
    transition: all 0.3s ease-in-out;
  }

  .btn-login{
    color: #0056b3!important;
    border-color: #007BFF !important;
    border:2px solid #0C4197;
    padding: 5px 15px;
  }

  .btn-login:hover {
    background-color: #007BFF;
    border:2px solid #0C4197;
    color: #fff !important;
    border-color: #007BFF;
  }

  .btn-register{
    transition: all 0.3s ease-in-out;
  }

  .btn-register{
    background-color: #007BFF;
    /* /* border-color: #007BFF;
    padding: 5px 15px; */
    color: #fff !important;  

    /* color: #0056b3!important; */
    border-color: #007BFF !important;
    border:2px solid #0C4197;
    padding: 5px 15px;
  }

  .btn-register:hover {
    background-color: #0056b3;
    border-color: #0056b3;
  }

  /* about us */
  

  /* footer */
  .footer a {
    text-decoration: none;
    transition: all 0.3s ease;
  }

  .footer a:hover {
    color: #ffffff !important;
  }

  .btn-social {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: 0.3s ease;
    border-color: rgba(255, 255, 255, 0.4);
  }

  .btn-social:hover {
    background-color: #ffffff;
    color: #007BFF !important;
  }

  .footer-menu a {
    font-size: 14px;
  }

  .footer-menu a:hover {
    color: #ffffff !important;
  }

  .footer h5 {
    letter-spacing: 0.5px;
  }

</style>

    @yield('styles')
</head>

<body>
    <div class=" bg-white p-0">
        <!-- Spinner Start -->
        
        <!-- Spinner End -->


      <!-- Navbar Start -->
<nav class="navbar navbar-expand-lg bg-white navbar-light shadow fixed-top p-0">
  <a href="{{ url('/') }}" class="navbar-brand d-flex align-items-center text-center py-0 px-4 px-lg-5">
    <h1 class="m-0 ">JobEntry</h1>
  </a>
  <button type="button" class="navbar-toggler me-4" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarCollapse">
    <div class="navbar-nav ms-auto p-4 p-lg-0">
      <a href="{{ url('/home') }}" class="nav-item nav-link ">Home</a>
      <a href="{{ url('/aboutus') }}" class="nav-item nav-link">About</a>
      <a href="{{ url('/') }}" class="nav-item nav-link active">Jobs</a>

      <div class="nav-item dropdown">
        <a href="/" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Job Seekers</a>
        <div class="dropdown-menu rounded-0 m-0">
          <a href="{{ url('/jobcategories') }}" class="dropdown-item">Job Categories</a>
          <a href="{{ url('/job-detail') }}" class="dropdown-item">Job Detail</a>
        </div>
      </div>

      <!-- <div class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Pages</a>
        <div class="dropdown-menu rounded-0 m-0">
          <a href="{{ url('/category') }}" class="dropdown-item">Job Category</a>
          <a href="{{ url('/testimonial') }}" class="dropdown-item">Testimonial</a>
          <a href="{{ url('/404') }}" class="dropdown-item">404</a>
        </div>
      </div> -->

      <a href="{{ url('/contact') }}" class="nav-item nav-link">Contact</a>
    </div>

    <!-- Laravel Auth Buttons -->
    @if (Route::has('login'))
      <div class=" ">
        @auth
          <a href="{{ url('/admin/dashboard') }}" class=" btn-register rounded-pill me-3 ">
            <i class="fa fa-tachometer-alt me-2"></i> Dashboard
          </a>
        @else
          <a href="{{ route('login') }}" class=" btn-login rounded-pill me-3 ">
            <i class="fa fa-sign-in-alt me-2"></i> Log In
          </a>
          @if (Route::has('register'))
            <a href="{{ route('register') }}" class="btn-register rounded-pill me-3 ">
              <i class="fa fa-user-plus me-2"></i> Register
            </a>
          @endif
        @endauth
      </div>
    @endif

    <!-- Post Job Button -->
    <!-- <a href="{{ route('register.employer') }}" class=" rounded-0 py-4 px-lg-5 d-none d-lg-block">
      Post A Job <i class="fa fa-arrow-right ms-3"></i>
    </a>
  </div> -->
</nav>
<!-- Navbar End -->





        @yield('content') 

        <footer class="footer mt-5 text-light">
  <div class="footer-top py-5">
    <div class="container">
      <div class="row g-4">

        <!-- ABOUT -->
        <div class="col-lg-4 col-md-4">
          <h5 class="fw-bold mb-3">About JobLinker</h5>
          <p class="small mb-3">
            JobLinker connects top talent with leading employers through a secure, transparent, and innovative platform.
            We help individuals grow their careers and empower organizations to hire with confidence.
          </p>
          <div class="d-flex gap-3 flex-wrap">
            <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
          </div>
        </div>

        <!-- QUICK LINKS -->
        <div class="col-lg-2 col-md-6">
          <h6 class="fw-bold mb-3">Quick Links</h6>
          <ul class="list-unstyled small">
            <li><a href="{{ url('/') }}" class="footer-link">Home</a></li>
            <li><a href="{{ url('about') }}" class="footer-link">About Us</a></li>
            <li><a href="{{ url('talktous') }}" class="footer-link">Talk to Us</a></li>
            <li><a href="{{ url('faqs') }}" class="footer-link">FAQs</a></li>
          </ul>
        </div>

        <!-- JOB SEEKERS -->
        <div class="col-lg-3 col-md-6">
          <h6 class="fw-bold mb-3">Job Seekers</h6>
          <ul class="list-unstyled small">
            <li><a href="{{ url('register') }}" class="footer-link">Create Account</a></li>
            <li><a href="{{ url('jobs') }}" class="footer-link">Browse Jobs</a></li>
            <li><a href="{{ url('login') }}" class="footer-link">Login</a></li>
            <li><a href="#" class="footer-link">Saved Jobs</a></li>
          </ul>
        </div>

        <!-- EMPLOYERS -->
        <div class="col-lg-3 col-md-6">
          <h6 class="fw-bold mb-3">Employers</h6>
          <ul class="list-unstyled small">
            <li><a href="{{ url('employer/register') }}" class="footer-link">Register Company</a></li>
            <li><a href="{{ url('employer/login') }}" class="footer-link">Employer Login</a></li>
            <li><a href="#" class="footer-link">Post a Job</a></li>
            <li><a href="#" class="footer-link">Manage Listings</a></li>
          </ul>
        </div>

      </div>
    </div>
  </div>

  <!-- COPYRIGHT BAR -->
  <div class="footer-bottom text-center py-3">
    <small>© {{ date('Y') }} <strong>63Makers</strong>. All Rights Reserved. | Built with 💼 & 💙</small>
  </div>
</footer>

<style>
/* ===== FOOTER BASE ===== */
.footer {
  background: linear-gradient(135deg, #0B1E33, #1A73E8);
  color: #fff;
  font-size: 0.95rem;
  overflow: hidden;
  position: relative;
  width: 100%;
}

.footer-top {
  position: relative;
  z-index: 2;
}

/* TEXT & LINKS */
.footer h5, .footer h6 {
  color: #fff;
  letter-spacing: 0.3px;
}

.footer-link {
  color: #dce6f9;
  text-decoration: none;
  display: inline-block;
  margin-bottom: 8px;
  transition: all 0.3s ease;
}

.footer-link:hover {
  color: #fff;
  transform: translateX(4px);
}

/* SOCIAL ICONS */
.social-link {
  color: #fff;
  font-size: 1rem;
  border: 1px solid rgba(255,255,255,0.3);
  width: 36px;
  height: 36px;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 50%;
  transition: all 0.3s ease;
}

.social-link:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(1.1);
}

/* COPYRIGHT */
.footer-bottom {
  background: rgba(0, 0, 0, 0.15);
  border-top: 1px solid rgba(255,255,255,0.1);
  margin-top: 20px;
}

/* ===== RESPONSIVE FIXES ===== */
@media (max-width: 992px) {
  .footer-top .col-md-6, .footer-top .col-lg-3, .footer-top .col-lg-2, .footer-top .col-lg-4 {
    text-align: center;
  }
  .footer-top {
    padding: 3rem 1rem;
  }
  .social-link {
    margin: 0 auto;
  }
  .footer .row {
    flex-wrap: wrap;
  }
}
</style>





        <!-- Back to Top -->
        <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
    </div>

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{asset('js/web/wow/wow.min.js')}}"></script>
    <!-- <script src="lib/wow/wow.min.js"></script> -->
    <script src="{{asset('js/web/easing/easing.min.js') }}"></script>
    <!-- <script src="lib/easing/easing.min.js"></script> -->
    <script src="{{asset('js/web/waypoints/waypoints.min.js') }}"></script>
    <!-- <script src="lib/waypoints/waypoints.min.js"></script> -->
    <script src="{{asset('js/web/owlcarousel/owl.carousel.min.js') }}"></script>
    <!-- <script src="lib/owlcarousel/owl.carousel.min.js"></script> -->

    <!-- Template Javascript -->
    <!-- <script src="js/main.js"></script> -->
    <script src="{{asset('js/web/js/main.js') }}"></script>

    @yield('scripts')
</body>

</html>