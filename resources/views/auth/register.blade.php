@extends('layouts.register')

@section('content')
<style>
  body {
    background: linear-gradient(135deg, #0b3d91, #1e90ff);
    font-family: 'Poppins', sans-serif;
    color: #0a192f;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    overflow-x: hidden;
  }

  .form-wrapper {
    width: 100%;
    max-width: 600px;
    padding: 45px 40px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 12px 35px rgba(0, 0, 0, 0.25);
    animation: fadeIn 0.8s ease;
    text-align: center;
  }

  .logo-box {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #0b3d91, #1e90ff);
    display: flex;
    justify-content: center;
    align-items: center;
    color: #ffffff;
    font-weight: 700;
    font-size: 1.4rem;
    margin: 0 auto 25px auto;
    box-shadow: 0 6px 15px rgba(30, 144, 255, 0.4);
  }

  .form-title {
    color: #0b3d91;
    font-weight: 700;
    font-size: 1.8rem;
    margin-bottom: 0.8rem;
  }

  .select {
    color: #333;
    font-weight: 500;
    margin-bottom: 1.8rem;
  }

  .btn-main {
    display: block;
    width: 100%;
    background: linear-gradient(to right, #0b3d91, #1e90ff);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
    margin-bottom: 1rem;
  }

  .btn-main:hover {
    background: linear-gradient(to right, #0056b3, #0088cc);
    transform: translateY(-2px);
  }

  .btn-main:last-child {
    margin-bottom: 0;
  }

  .footer-text {
    margin-top: 1.5rem;
    font-size: 0.9rem;
    color: #555;
  }

  .footer-text a {
    color: #1e90ff;
    text-decoration: none;
    font-weight: 500;
  }

  .footer-text a:hover {
    text-decoration: underline;
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(25px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>

<div class="form-wrapper">
  <div class="logo-box">LOGO</div>
  <h2 class="form-title">Join Our Platform</h2>
  <p class="select">Select your registration type to continue</p>

  <a href="{{ route('register.jobseeker') }}" class="btn-main">Register as Job Seeker</a>
  <a href="{{ route('register.employer') }}" class="btn-main">Register as Employer</a>

  <p class="footer-text">
    Already have an account? <a href="{{ route('login') }}">Login here</a>
  </p>
</div>
@endsection
