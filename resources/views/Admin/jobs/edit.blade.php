@extends('layouts.admindashboard')

@section('content')
<style>
  /* === Modern Classic Blueback Theme === */
  body {
    background: #f7faff;
  }

  .card-modern {
    background: #ffffff;
    border: none;
    border-radius: 16px;
    box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    padding: 2rem;
    transition: all 0.3s ease;
  }

  .card-modern:hover {
    transform: translateY(-3px);
  }

  .card-modern h2 {
    color: #0d3b66;
    font-weight: 700;
    margin-bottom: 1.5rem;
  }

  .form-label {
    font-weight: 600;
    color: #0d3b66;
  }

  .form-control {
    border-radius: 10px;
    border: 1px solid #cfd8e3;
    padding: 0.75rem 1rem;
    box-shadow: none !important;
    transition: all 0.2s ease;
  }

  .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 0.2rem rgba(37, 99, 235, 0.15);
  }

  .btn-primary, .btn-success, .btn-outline-primary {
    border-radius: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
  }

  .btn-primary {
    background: #2563eb;
    border: none;
  }

  .btn-success {
    background: #0d9488;
    border: none;
  }

  .btn-outline-primary {
    border-color: #2563eb;
    color: #2563eb;
  }

  .btn-outline-primary:hover {
    background: #2563eb;
    color: white;
  }

  .alert {
    border-radius: 10px;
    font-weight: 500;
  }

  .add-btn {
    font-size: 0.9rem;
    padding: 0.35rem 0.75rem;
  }

  .w-100 {
    border-radius: 12px !important;
    padding: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.4px;
  }
</style>

<div class="container py-5">
  <div class="card-modern">
    <h2>Edit Job – {{ $job->job_title }}</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $e)
            <li>{{ $e }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.jobs.update', $job->id) }}">
      @csrf
      @method('PUT')

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Job Title</label>
          <input type="text" name="job_title" value="{{ old('job_title', $job->job_title) }}" class="form-control" required>
        </div>

        {{-- Company name is visible but read-only --}}
        <div class="col-md-6 mb-3">
          <label class="form-label">Company Name</label>
          <input type="text" name="company_name" value="{{ old('company_name', $job->company_name) }}" class="form-control" readonly style="background-color: #f3f4f6; cursor: not-allowed;">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-control" required>
            <option value="">Select</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}" @if(old('category_id', $job->category_id)==$cat->id) selected @endif>{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Industry</label>
          <select name="industry_id" class="form-control" required>
            <option value="">Select</option>
            @foreach($industries as $ind)
              <option value="{{ $ind->id }}" @if(old('industry_id', $job->industry_id)==$ind->id) selected @endif>{{ $ind->name }}</option>
            @endforeach
          </select>
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Job Type</label>
          <select name="job_type" class="form-control" required>
            <option value="full_time" @if(old('job_type', $job->job_type)=='full_time') selected @endif>Full Time</option>
            <option value="part_time" @if(old('job_type', $job->job_type)=='part_time') selected @endif>Part Time</option>
            <option value="remote" @if(old('job_type', $job->job_type)=='remote') selected @endif>Remote</option>
            <option value="internship" @if(old('job_type', $job->job_type)=='internship') selected @endif>Internship</option>
            <option value="contract" @if(old('job_type', $job->job_type)=='contract') selected @endif>Contract</option>
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Location</label>
          <input name="location" class="form-control" value="{{ old('location', $job->location) }}">
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">Salary Range</label>
        <input name="salary_range" class="form-control" value="{{ old('salary_range', $job->salary_range) }}">
      </div>

      <div class="mb-3">
        <label class="form-label">Job Description</label>
        <textarea name="job_description" class="form-control" rows="5" required>{{ old('job_description', $job->job_description) }}</textarea>
      </div>

      {{-- 🧩 Role Descriptions --}}
      @php
      $roleDescriptions = is_string($job->role_description)
          ? json_decode($job->role_description, true)
          : (is_array($job->role_description) ? $job->role_description : []);
      $roleDescriptions = is_array($roleDescriptions) ? $roleDescriptions : [''];
      @endphp
      <div class="mb-3">
        <label class="form-label">Role Description</label>
        <div id="role-description-wrapper">
          @foreach($roleDescriptions as $i => $role)
            <input type="text" name="role_description[]" value="{{ $role }}" class="form-control mb-2">
          @endforeach
        </div>
        <button type="button" class="btn btn-outline-primary add-btn" onclick="addField('role-description-wrapper', 'role_description[]')">+ Add Role</button>
      </div>

      {{-- 🧩 Qualifications --}}
      @php
      $qualifications = is_string($job->qualifications)
          ? json_decode($job->qualifications, true)
          : (is_array($job->qualifications) ? $job->qualifications : []);
      $qualifications = is_array($qualifications) ? $qualifications : [''];
      @endphp
      <div class="mb-3">
        <label class="form-label">Qualifications</label>
        <div id="qualification-wrapper">
          @foreach($qualifications as $i => $qual)
            <input type="text" name="qualifications[]" value="{{ $qual }}" class="form-control mb-2">
          @endforeach
        </div>
        <button type="button" class="btn btn-outline-primary add-btn" onclick="addField('qualification-wrapper', 'qualifications[]')">+ Add Qualification</button>
      </div>

      {{-- 🧩 Requirements --}}
      @php
      $requirements = is_string($job->requirements)
          ? json_decode($job->requirements, true)
          : (is_array($job->requirements) ? $job->requirements : []);
      $requirements = is_array($requirements) ? $requirements : [''];
      @endphp
      <div class="mb-3">
        <label class="form-label">Requirements</label>
        <div id="requirement-wrapper">
          @foreach($requirements as $i => $req)
            <input type="text" name="requirements[]" value="{{ $req }}" class="form-control mb-2">
          @endforeach
        </div>
        <button type="button" class="btn btn-outline-primary add-btn" onclick="addField('requirement-wrapper', 'requirements[]')">+ Add Requirement</button>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Deadline</label>
          <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $job->deadline) }}" required>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-control">
            <option value="active" @if(old('status', $job->status)=='active') selected @endif>Active</option>
            <option value="draft" @if(old('status', $job->status)=='draft') selected @endif>Draft</option>
            <option value="closed" @if(old('status', $job->status)=='closed') selected @endif>Closed</option>
          </select>
        </div>
      </div>

      <button type="submit" class="btn btn-success w-100 mt-3">Update Job</button>
    </form>
  </div>
</div>

<script>
function addField(wrapperId, fieldName) {
  const container = document.getElementById(wrapperId);
  const input = document.createElement('input');
  input.type = 'text';
  input.name = fieldName;
  input.classList.add('form-control', 'mb-2');
  container.appendChild(input);
}
</script>
@endsection
