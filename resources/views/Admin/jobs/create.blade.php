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

  .btn-primary {
    background: #2563eb;
    border: none;
    border-radius: 10px;
    font-weight: 600;
    letter-spacing: 0.5px;
    padding: 0.75rem;
  }

  .btn-primary:hover {
    background: #1e4fd1;
  }

  .alert {
    border-radius: 10px;
    font-weight: 500;
  }

  .row > .mb-3 {
    margin-bottom: 1.2rem !important;
  }

  textarea.form-control {
    resize: none;
  }

  .company-preview {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-top: 10px;
  }

  .company-preview img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
  }
</style>

<div class="container py-5">
  <div class="card-modern">
    <h2>Post a Job (Admin)</h2>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
      </div>
    @endif

    <form method="POST" action="{{ route('admin.jobs.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label class="form-label">Job Title</label>
        <input type="text" name="job_title" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Choose Company Option</label>
        <select name="company_option" id="company_option" class="form-control" required onchange="toggleCompanyField()">
          <option value="">Select Option</option>
          <option value="existing">Select Existing Employer</option>
          <option value="manual">Enter Manually</option>
        </select>
      </div>

      {{-- Existing Company --}}
      <div class="mb-3" id="existing_company" style="display:none;">
        <label class="form-label">Select Employer</label>
        <select name="employer_id" id="employer_select" class="form-control" onchange="showCompanyDetails()">
          <option value="">Select Employer</option>
          @foreach($employers as $employer)
            <option 
              value="{{ $employer->id }}" 
              data-logo="{{ $employer->company_logo ? asset('storage/'.$employer->company_logo) : '' }}"
              data-email="{{ $employer->email }}"
              data-phone="{{ $employer->phone }}"
            >
              {{ $employer->company_name }}
            </option>
          @endforeach
        </select>

        {{-- Auto display existing company info --}}
        <div id="company_info" class="company-preview" style="display:none;">
          <img id="company_logo_preview" src="" alt="Company Logo">
          <div>
            <p class="mb-1"><strong>Email:</strong> <span id="company_email"></span></p>
            <p class="mb-0"><strong>Phone:</strong> <span id="company_phone"></span></p>
          </div>
        </div>
      </div>

      {{-- Manual Company --}}
      <div id="manual_company" style="display:none;">
        <div class="mb-3">
          <label class="form-label">Company Name</label>
          <input type="text" name="company_name" class="form-control">
        </div>

        <div class="mb-3">
          <label class="form-label">Company Email</label>
          <input type="email" name="email" class="form-control" placeholder="company@email.com">
        </div>

        <div class="mb-3">
          <label class="form-label">Company Phone</label>
          <input type="text" name="phone" class="form-control" placeholder="+123456789">
        </div>

        <div class="mb-3">
          <label class="form-label">Upload Company Logo</label>
          <input type="file" name="company_logo" class="form-control" accept="image/*">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Location</label>
          <input type="text" name="location" class="form-control">
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Salary Range</label>
          <input type="text" name="salary_range" class="form-control">
        </div>
      </div>

      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">Category</label>
          <select name="category_id" class="form-control" required>
            <option value="">Select Category</option>
            @foreach($categories as $cat)
              <option value="{{ $cat->id }}">{{ $cat->name }}</option>
            @endforeach
          </select>
        </div>

        <div class="col-md-6 mb-3">
          <label class="form-label">Industry</label>
          <select name="industry_id" class="form-control" required>
            <option value="">Select Industry</option>
            @foreach($industries as $ind)
              <option value="{{ $ind->id }}">{{ $ind->name }}</option>
            @endforeach
          </select>
        </div>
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
        <label class="form-label">Job Description</label>
        <textarea name="job_description" class="form-control" rows="4" required></textarea>
      </div>

      {{-- Dynamic Textareas --}}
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

      <button type="submit" class="btn btn-primary w-100 mt-3">Post Job</button>
    </form>
  </div>
</div>

<script>
function toggleCompanyField() {
  const option = document.getElementById('company_option').value;
  document.getElementById('existing_company').style.display = option === 'existing' ? 'block' : 'none';
  document.getElementById('manual_company').style.display = option === 'manual' ? 'block' : 'none';
  document.getElementById('company_info').style.display = 'none';
}

function showCompanyDetails() {
  const select = document.getElementById('employer_select');
  const option = select.options[select.selectedIndex];
  const logo = option.getAttribute('data-logo');
  const email = option.getAttribute('data-email');
  const phone = option.getAttribute('data-phone');

  if (logo || email || phone) {
    document.getElementById('company_info').style.display = 'flex';
    document.getElementById('company_logo_preview').src = logo || '';
    document.getElementById('company_email').textContent = email || 'N/A';
    document.getElementById('company_phone').textContent = phone || 'N/A';
  } else {
    document.getElementById('company_info').style.display = 'none';
  }
}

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
