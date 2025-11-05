@extends('layouts.app')

@section('content')


<style>
  /* === Colors & Buttons (direct, no :root) === */
  .blue-black-grad {
    background: linear-gradient(135deg, #0B1E33 0%, #1A73E8 100%);
  }
  .main-blue { color: #1A73E8 !important; }
  .blue-black { color: #0B1E33 !important; }
  .light-blue-bg { background-color: #E9F2FF !important; color: #0B1E33; }

  .btn-blue-gradient {
    background: linear-gradient(135deg, #0B1E33, #1A73E8);
    color: #fff !important;
    border: none;
    padding: 10px 20px;
    font-weight: 600;
    border-radius: 40px;
    transition: transform .18s ease, box-shadow .18s ease, opacity .18s ease;
  }
  .btn-blue-gradient:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 30px rgba(26,115,232,0.18);
    opacity: 0.98;
  }

  .btn-light-blue {
    background: #E9F2FF;
    color: #0B1E33 !important;
    border: 1px solid #d2e4ff;
    padding: 10px 18px;
    font-weight: 600;
    border-radius: 40px;
    transition: transform .18s, box-shadow .18s;
  }
  .btn-light-blue:hover {
    background: #d9e8ff;
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(26,115,232,0.12);
  }

  /* === Hero === */
  .about-hero {
    min-height: 52vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    padding: 60px 0;
    color: #ffffff;
  }
  .about-hero h1 { font-size: clamp(2.0rem, 3.5vw, 3.2rem); font-weight:700; margin-bottom: .6rem; }
  .about-hero p.lead { font-size: clamp(1rem, 1.6vw, 1.125rem); opacity: .95; max-width: 820px; margin: 0 auto; }

  /* === Layout & Cards === */
  .section-title {
    color: white;
    font-size: 1.6rem;
    margin-bottom: 1rem;
    font-weight: 700;
    position: relative;
    display: inline-block;
  }
  .section-title::after {
    content: "";
    display: block;
    width: 64px;
    height: 4px;
    background: #1A73E8;
    margin-top: 12px;
    border-radius: 3px;
  }

  .rounded-4 { border-radius: 16px !important; }
  .shadow-lg { box-shadow: 0 12px 35px rgba(11,30,51,0.08); }

  .value-card {
    transition: transform .28s cubic-bezier(.2,.9,.2,1), box-shadow .28s;
    border-radius: 12px;
    background: #fff;
    padding: 28px;
    height: 100%;
  }
  .value-card .icon {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #F0F7FF;
    color: #1A73E8;
    font-size: 24px;
    margin-bottom: 14px;
    box-shadow: 0 6px 18px rgba(26,115,232,0.06);
  }
  .value-card h5 { margin-bottom: .6rem; font-weight:700; color:#0B1E33; }
  .value-card p { color: #6b7280; }

  .value-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 16px 40px rgba(11,30,51,0.08);
  }

  /* === Image grid styling for "Who We Are" */
  .about-image-grid {
    border-radius: 12px;
    overflow: hidden;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
  }
  .about-image-grid img { width:100%; height:100%; object-fit:cover; display:block; }

  /* === CTA === */
  .about-cta { padding: 48px 0; color: #fff; text-align:center; border-radius: 12px; }
  .about-cta p { color: rgba(255,255,255,0.95); margin-bottom: 22px; }

  /* === Small responsive tweaks === */
  @media (max-width: 991px) {
    .about-hero { padding: 40px 1.25rem; }
    .value-card { padding: 20px; }
  }

  @media (max-width: 575px) {
    .about-hero h1 { font-size: 1.8rem; }
    .about-hero p.lead { font-size: .98rem; }
  }
</style>

<!-- ===== HERO SECTION ===== -->
<section class="about-hero blue-black-grad">
  <div class="container">
    <h1 class="text-white">About Works</h1>
    <p class="lead mx-auto">
      Connecting talent with opportunity — empowering employers and job seekers through technology, trust, and thoughtful design.
    </p>
  </div>
</section>

<!-- ===== MISSION & VISION ===== -->
<section id="mission" class="py-5 light-blue-bg">
  <div class="container">
    <div class="row g-4 align-items-stretch">
      <div class="col-md-6">
        <div class="value-card shadow-sm rounded-4">
          <div class="icon"><i class="fa fa-bullseye"></i></div>
          <h5>Our Mission</h5>
          <p class="mb-0">To connect talented professionals and reputable employers through a fast, transparent, and secure platform that increases hiring efficiency and career mobility.</p>
        </div>
      </div>
      <div class="col-md-6">
        <div class="value-card shadow-sm rounded-4">
          <div class="icon"><i class="fa fa-eye"></i></div>
          <h5>Our Vision</h5>
          <p class="mb-0">To be the go-to career marketplace where opportunity and talent meet — powered by data, guided by fairness, and designed for growth.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CORE VALUES ===== -->
<section class="py-5">
  <div class="container text-center">
    <h2 class="section-title">Core Values</h2>

    <div class="row g-4 mt-3">
      <div class="col-md-3">
        <div class="value-card light-blue-bg text-center">
          <div class="icon"><i class="fa fa-shield-alt"></i></div>
          <h5>Integrity</h5>
          <p class="small text-muted">Honest, accountable and dependable in all interactions.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="value-card light-blue-bg text-center">
          <div class="icon"><i class="fa fa-lightbulb"></i></div>
          <h5>Innovation</h5>
          <p class="small text-muted">We iterate and build smart experiences that help people succeed.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="value-card light-blue-bg text-center">
          <div class="icon"><i class="fa fa-users"></i></div>
          <h5>Collaboration</h5>
          <p class="small text-muted">We believe partnerships and community scale impact.</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="value-card light-blue-bg text-center">
          <div class="icon"><i class="fa fa-award"></i></div>
          <h5>Excellence</h5>
          <p class="small text-muted">We deliver standards-driven results for both employers and candidates.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- ===== CTA ===== -->
<section class="py-5 about-cta blue-black-grad">
  <div class="container text-center">
    <h3 class="fw-bold mb-2">Ready to find the right fit?</h3>
    <p class="mb-4" style="opacity:.95;">Create an account and start applying or post your first job — fast, secure and professional.</p>
    <a href="{{ url('register') }}" class="btn btn-light-blue">Get Started</a>
  </div>
</section>


<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Simple 'aos' style reveal for visible elements
    const reveals = document.querySelectorAll('.value-card, .about-image-grid, .section-title');
    const obs = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.style.opacity = 1;
          entry.target.style.transform = 'translateY(0)';
          entry.target.style.transition = 'opacity .6s ease, transform .6s ease';
          obs.unobserve(entry.target);
        }
      });
    }, { threshold: 0.18 });

    reveals.forEach(el => {
      el.style.opacity = 0;
      el.style.transform = 'translateY(18px)';
      obs.observe(el);
    });
  });
</script>

@endsection
