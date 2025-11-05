@extends('layouts.dashboard')

@section('content')
<div class="container py-5">
  <h4 class="mb-4">Post a Job</h4>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- ✅ Company Information Section --}}
  <div class="card p-3 mb-4 shadow-sm border-0">
    <h5 class="mb-3">Company Information</h5>
    <div class="row">
      <div class="col-md-3 text-center">
        @if(Auth::user()->company_logo)
          <img src="{{ asset('storage/' . Auth::user()->company_logo) }}" alt="Company Logo" class="img-fluid rounded" style="max-height: 120px;">
        @else
          <img src="{{ asset('images/default-logo.png') }}" alt="No Logo" class="img-fluid rounded" style="max-height: 120px; opacity: 0.6;">
        @endif
      </div>
      <div class="col-md-9">
        <div class="mb-3">
          <label class="form-label">Company Name</label>
          <input type="text" class="form-control" value="{{ Auth::user()->company_name ?? 'Unknown Company' }}" readonly>
        </div>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Email</label>
            <input type="text" class="form-control" value="{{ Auth::user()->email }}" readonly>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Phone</label>
            <input type="text" class="form-control" value="{{ Auth::user()->phone ?? 'N/A' }}" readonly>
          </div>
        </div>
      </div>
    </div>
  </div>

  <form method="POST" action="{{ route('employer.jobs.store') }}">
    @csrf

    <div class="mb-3">
      <label class="form-label">Job Title</label>
      <input type="text" name="job_title" class="form-control" required>
    </div>

    <div class="mb-3">
      <label class="form-label">Category</label>
      <select name="category_id" class="form-control" required>
        <option value="">Select category</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Industry</label>
      <select name="industry_id" class="form-control" required>
        <option value="">Select industry</option>
        @foreach($industries as $ind)
          <option value="{{ $ind->id }}">{{ $ind->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Job Type</label>
      <select name="job_type" class="form-control">
        <option value="full_time">Full Time</option>
        <option value="part_time">Part Time</option>
        <option value="remote">Remote</option>
        <option value="internship">Internship</option>
        <option value="contract">Contract</option>
      </select>
    </div>

    <div class="mb-3">
      <label class="form-label">Location</label>
      <input type="text" name="location" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Salary Range</label>
      <input type="text" name="salary_range" class="form-control">
    </div>

    <div class="mb-3">
      <label class="form-label">Job Description</label>
      <textarea name="job_description" class="form-control" rows="4" required></textarea>
    </div>

    {{-- ✅ Dynamic Textareas --}}
    <div class="mb-3">
      <label class="form-label">Qualifications (List)</label>
      <div id="qualifications-wrapper">
        <textarea name="qualifications[]" class="form-control mb-2" rows="2" placeholder="Qualification 1"></textarea>
      </div>
      <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('qualifications-wrapper', 'qualifications[]')">+ Add Qualification</button>
    </div>

    <div class="mb-3">
      <label class="form-label">Role Description (List)</label>
      <div id="roles-wrapper">
        <textarea name="role_description[]" class="form-control mb-2" rows="2" placeholder="Responsibility 1"></textarea>
      </div>
      <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('roles-wrapper', 'role_description[]')">+ Add Role</button>
    </div>

    <div class="mb-3">
      <label class="form-label">Requirements (List)</label>
      <div id="requirements-wrapper">
        <textarea name="requirements[]" class="form-control mb-2" rows="2" placeholder="Requirement 1"></textarea>
      </div>
      <button type="button" class="btn btn-outline-primary btn-sm" onclick="addField('requirements-wrapper', 'requirements[]')">+ Add Requirement</button>
    </div>

    <div class="mb-3">
      <label class="form-label">Deadline</label>
      <input type="date" name="deadline" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-success w-100 mt-3">Post Job</button>
  </form>
</div>

<script>
function addField(wrapperId, fieldName) {
  const container = document.getElementById(wrapperId);
  const textarea = document.createElement('textarea');
  textarea.name = fieldName;
  textarea.classList.add('form-control', 'mb-2');
  textarea.rows = 2;
  container.appendChild(textarea);
}
</script>
@endsection
