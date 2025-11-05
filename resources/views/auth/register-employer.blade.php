@extends('layouts.register')

@section('content')
<style>
  body {
    background: linear-gradient(160deg, #0a192f, #112d4e, #1b263b);
    font-family: "Inter", "Poppins", sans-serif;
    color: #0a192f;
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
  }

  .form-wrapper {
    width: 100%;
    max-width: 700px;
    padding: 40px 35px;
    background: #ffffff;
    border-radius: 20px;
    box-shadow: 0 15px 45px rgba(0, 0, 0, 0.25);
    animation: fadeIn 0.8s ease;
  }

  .logo-box {
    width: 90px;
    height: 90px;
    border-radius: 50%;
    background: linear-gradient(135deg, #007bff, #00aaff);
    display: flex;
    justify-content: center;
    align-items: center;
    color: white;
    font-weight: 700;
    font-size: 24px;
    margin: 0 auto 25px auto;
    box-shadow: 0 6px 15px rgba(0, 123, 255, 0.4);
  }

  .form-title {
    text-align: center;
    color: #0a192f;
    font-weight: 700;
    font-size: 1.6rem;
    margin-bottom: 1.8rem;
  }

  /* Floating label input */
  .form-group {
    position: relative;
    margin-bottom: 1.5rem;
  }

  .form-input {
    width: 100%;
    padding: 14px 12px;
    border: none;
    border-radius: 10px;
    background: #f9fafc;
    font-size: 1rem;
    color: #0a192f;
    transition: all 0.3s ease;
  }

  .form-input:focus {
    outline: none;
    background: #fff;
    box-shadow: 0 0 0 2px #007bff40;
  }

  .form-label {
    position: absolute;
    top: 14px;
    left: 14px;
    color: #6c757d;
    font-size: 0.95rem;
    pointer-events: none;
    transition: all 0.2s ease;
  }

  .form-input:focus + .form-label,
  .form-input:not(:placeholder-shown) + .form-label {
    top: -8px;
    left: 10px;
    font-size: 0.8rem;
    background: #fff;
    padding: 0 6px;
    color: #007bff;
    font-weight: 600;
  }

  .btn-main {
    width: 100%;
    background: linear-gradient(to right, #007bff, #00aaff);
    color: white;
    border: none;
    border-radius: 12px;
    padding: 12px 0;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.3s ease;
  }

  .btn-main:hover {
    background: linear-gradient(to right, #0056b3, #0088cc);
    transform: translateY(-2px);
  }

  @keyframes fadeIn {
    from {
      opacity: 0;
      transform: translateY(20px);
    }
    to {
      opacity: 1;
      transform: translateY(0);
    }
  }
</style>
<div class="form-wrapper">
  <div class="logo-box">LOGO</div>
  <h2 class="form-title">Employer Registration</h2>

  <form method="POST" action="{{ route('register.employer.submit') }}" enctype="multipart/form-data">
    @csrf

    @if ($errors->any())
      <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row">
      <div class="col-md-3 form-group">
        <input type="text" name="company_name" class="form-input" placeholder=" " required>
        <label class="form-label">Company Name</label>
      </div>
      <div class="col-md-3 form-group">
        <input type="text" name="name" class="form-input" placeholder=" " required>
        <label class="form-label">Contact Person</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="email" name="email" class="form-input" placeholder=" " required>
        <label class="form-label">Email</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="text" name="phone" class="form-input" placeholder=" " required>
        <label class="form-label">Phone</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="text" name="country" class="form-input" placeholder=" " required>
        <label class="form-label">Country</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="url" name="website" class="form-input" placeholder=" ">
        <label class="form-label">Website</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="text" name="company_role" class="form-input" placeholder=" " required>
        <label class="form-label">Your Role in Company</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="file" name="company_logo" class="form-input" placeholder=" ">
        <label class="form-label">Company Logo</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="text" name="industry" class="form-input" placeholder=" " required>
        <label class="form-label">Industry</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="text" name="location" class="form-input" placeholder=" " required>
        <label class="form-label">Location</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="password" name="password" class="form-input" placeholder=" " required>
        <label class="form-label">Password</label>
      </div>
      <div class="col-md-6 form-group">
        <input type="password" name="password_confirmation" class="form-input" placeholder=" " required>
        <label class="form-label">Confirm Password</label>
      </div>
    </div>

    <button type="submit" class="btn-main mt-3">Register as Employer</button>
  </form>
</div>


@endsection
