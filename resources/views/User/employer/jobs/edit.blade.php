
@extends('layouts.dashboard')

@section('content')
<div class="container py-4">
  <h4>Edit Job</h4>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
  @endif

  <form method="POST" action="{{ route('employer.jobs.update', $job->id) }}">
    @csrf
    @method('PUT')

    {{-- ✅ Employer Info (Read-only) --}}
    <div class="card mb-4 border-0 shadow-sm">
      <div class="card-body">
        <h6 class="fw-bold text-success mb-3">Company Information</h6>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Company Name</label>
            <input type="text" class="form-control" value="{{ Auth::user()->company_name ?? 'Unknown Company' }}" readonly>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Company Email</label>
            <input type="text" class="form-control" value="{{ Auth::user()->email }}" readonly>
          </div>

          <div class="col-md-6 mb-3">
            <label class="form-label">Company Phone</label>
            <input type="text" class="form-control" value="{{ Auth::user()->phone }}" readonly>
          </div>
        </div>
      </div>
    </div>

    {{-- ✅ Job Details --}}
    <div class="mb-3">
      <label>Job Title</label>
      <input name="job_title" class="form-control" value="{{ old('job_title', $job->job_title) }}" required>
    </div>

    <div class="mb-3">
      <label>Category</label>
      <select name="category_id" class="form-control" required>
        <option value="">Select</option>
        @foreach($categories as $cat)
          <option value="{{ $cat->id }}" @selected(old('category_id', $job->category_id) == $cat->id)>{{ $cat->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Industry</label>
      <select name="industry_id" class="form-control" required>
        <option value="">Select</option>
        @foreach($industries as $ind)
          <option value="{{ $ind->id }}" @selected(old('industry_id', $job->industry_id) == $ind->id)>{{ $ind->name }}</option>
        @endforeach
      </select>
    </div>

    <div class="mb-3">
      <label>Job Type</label>
      <select name="job_type" class="form-control" required>
        <option value="full_time" @selected(old('job_type', $job->job_type) == 'full_time')>Full Time</option>
        <option value="part_time" @selected(old('job_type', $job->job_type) == 'part_time')>Part Time</option>
        <option value="remote" @selected(old('job_type', $job->job_type) == 'remote')>Remote</option>
        <option value="internship" @selected(old('job_type', $job->job_type) == 'internship')>Internship</option>
        <option value="contract" @selected(old('job_type', $job->job_type) == 'contract')>Contract</option>
      </select>
    </div>

    <div class="mb-3">
      <label>Location</label>
      <input name="location" class="form-control" value="{{ old('location', $job->location) }}">
    </div>

    <div class="mb-3">
      <label>Salary Range</label>
      <input name="salary_range" class="form-control" value="{{ old('salary_range', $job->salary_range) }}">
    </div>

    <div class="mb-3">
      <label>Job Description</label>
      <textarea name="job_description" class="form-control" rows="5" required>{{ old('job_description', $job->job_description) }}</textarea>
    </div>

    {{-- ✅ Role Descriptions --}}
    @php
      $roleDescriptions = is_string($job->role_description)
          ? json_decode($job->role_description, true)
          : (is_array($job->role_description) ? $job->role_description : []);
      $roleDescriptions = is_array($roleDescriptions) ? $roleDescriptions : [''];
    @endphp

    <div class="mb-3">
      <label>Role Description</label>
      <div id="role-description-wrapper">
        @foreach($roleDescriptions as $role)
          <div class="d-flex mb-2">
            <input type="text" name="role_description[]" value="{{ $role }}" class="form-control">
            <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRole()">+ Add Role</button>
    </div>

    {{-- ✅ Qualifications --}}
    @php
      $qualifications = is_string($job->qualifications)
          ? json_decode($job->qualifications, true)
          : (is_array($job->qualifications) ? $job->qualifications : []);
      $qualifications = is_array($qualifications) ? $qualifications : [''];
    @endphp

    <div class="mb-3">
      <label>Qualifications</label>
      <div id="qualification-wrapper">
        @foreach($qualifications as $qual)
          <div class="d-flex mb-2">
            <input type="text" name="qualifications[]" value="{{ $qual }}" class="form-control">
            <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addQualification()">+ Add Qualification</button>
    </div>

    {{-- ✅ Requirements --}}
    @php
      $requirements = is_string($job->requirements)
          ? json_decode($job->requirements, true)
          : (is_array($job->requirements) ? $job->requirements : []);
      $requirements = is_array($requirements) ? $requirements : [''];
    @endphp

    <div class="mb-3">
      <label>Requirements</label>
      <div id="requirement-wrapper">
        @foreach($requirements as $req)
          <div class="d-flex mb-2">
            <input type="text" name="requirements[]" value="{{ $req }}" class="form-control">
            <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
          </div>
        @endforeach
      </div>
      <button type="button" class="btn btn-sm btn-outline-primary" onclick="addRequirement()">+ Add Requirement</button>
    </div>

    <div class="mb-3">
      <label>Deadline</label>
      <input type="date" name="deadline" class="form-control" value="{{ old('deadline', $job->deadline) }}" required>
    </div>

    <div class="mb-3">
      <label>Status</label>
      <select name="status" class="form-control">
        <option value="active" @selected(old('status', $job->status) == 'active')>Active</option>
        <option value="draft" @selected(old('status', $job->status) == 'draft')>Draft</option>
        <option value="closed" @selected(old('status', $job->status) == 'closed')>Closed</option>
      </select>
    </div>

    <button class="btn btn-primary">Update Job</button>
    <a href="{{ route('employer.jobs.index') }}" class="btn btn-link">Back</a>
  </form>
</div>

{{-- ✅ Dynamic Fields JS --}}
<script>
function addRole() {
  const container = document.getElementById('role-description-wrapper');
  const div = document.createElement('div');
  div.classList.add('d-flex', 'mb-2');
  div.innerHTML = `
    <input type="text" name="role_description[]" class="form-control">
    <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
  `;
  container.appendChild(div);
}

function addQualification() {
  const container = document.getElementById('qualification-wrapper');
  const div = document.createElement('div');
  div.classList.add('d-flex', 'mb-2');
  div.innerHTML = `
    <input type="text" name="qualifications[]" class="form-control">
    <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
  `;
  container.appendChild(div);
}

function addRequirement() {
  const container = document.getElementById('requirement-wrapper');
  const div = document.createElement('div');
  div.classList.add('d-flex', 'mb-2');
  div.innerHTML = `
    <input type="text" name="requirements[]" class="form-control">
    <button type="button" class="btn btn-danger ms-2 remove-field">X</button>
  `;
  container.appendChild(div);
}

document.addEventListener('click', function(e) {
  if (e.target.classList.contains('remove-field')) {
    e.target.closest('.d-flex').remove();
  }
});
</script>
@endsection
