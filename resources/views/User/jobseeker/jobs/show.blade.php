@extends('layouts.dashboard')

@section('title', $job->job_title)

@section('content')

@if ($errors->any())
      <div class="alert alert-danger rounded-3">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- flash --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
<div class="container py-5">
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="d-flex align-items-center mb-4">
                @if ($job->company_logo)
                    <img src="{{ asset('storage/' . $job->company_logo) }}" 
                         alt="{{ $job->company_name }}" 
                         class="me-3 rounded-circle" 
                         style="width: 60px; height: 60px; object-fit: cover;">
                @endif
                <div>
                    <h3 class="fw-bold mb-0">{{ $job->job_title }}</h3>
                    <p class="text-muted mb-0">{{ $job->company_name }}</p>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <strong>Location:</strong> {{ $job->location }}
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Category:</strong> {{ $job->category->name ?? 'N/A' }}
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Industry:</strong> {{ $job->industry->name ?? 'N/A' }}
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-4 mb-2">
                    <strong>Job Type:</strong> {{ ucfirst($job->job_type) }}
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Salary Range:</strong> {{ $job->salary_range ?? 'Negotiable' }}
                </div>
                <div class="col-md-4 mb-2">
                    <strong>Deadline:</strong> {{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}
                </div>
            </div>

            <hr>

            <h5 class="fw-bold mt-3">Job Description</h5>
            <p>{!! nl2br(e($job->job_description)) !!}</p>

            @if(!empty($job->role_description))
                <h5 class="fw-bold mt-4">Role Description</h5>
                <ul>
                    @foreach($job->role_description as $role)
                        <li>{{ $role }}</li>
                    @endforeach
                </ul>
            @endif

            @if(!empty($job->qualifications))
                <h5 class="fw-bold mt-4">Qualifications</h5>
                <ul>
                    @foreach($job->qualifications as $qual)
                        <li>{{ $qual }}</li>
                    @endforeach
                </ul>
            @endif

            @if(!empty($job->requirements))
                <h5 class="fw-bold mt-4">Requirements</h5>
                <ul>
                    @foreach($job->requirements as $req)
                        <li>{{ $req }}</li>
                    @endforeach
                </ul>
            @endif

            <hr>

            <div class="mt-4 d-flex justify-content-between">
              <!-- Apply Button -->

    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#applyModal">
        <i class="bi bi-send"></i> Apply Now
    </button>


<!-- Application Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('jobseeker.jobs.apply', $job->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title" id="applyModalLabel">Apply for {{ $job->job_title }}</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>

        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" class="form-control" value="{{ Auth::user()->name }}" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" value="{{ Auth::user()->email }}" readonly>
          </div>

          @if (Auth::user()->resume)
              <p class="text-success">
                <i class="bi bi-check-circle"></i> Existing CV on file: 
                <a href="{{ asset('storage/' . Auth::user()->resume) }}" target="_blank">View CV</a>
              </p>
              <div class="form-check mt-2">
                <input class="form-check-input" type="checkbox" name="update_cv" id="update_cv">
                <label class="form-check-label" for="update_cv">
                  Upload a new CV instead
                </label>
              </div>
              <div class="mt-2" id="newCvUpload" style="display:none;">
                <label class="form-label">Upload New CV (PDF/DOCX)</label>
                <input type="file" class="form-control" name="resume" accept=".pdf,.doc,.docx">
              </div>
          @else
              <div class="mb-3">
                <label class="form-label">Upload Your CV (PDF/DOCX)</label>
                <input type="file" class="form-control" name="resume" required accept=".pdf,.doc,.docx">
              </div>
          @endif

          <div class="mb-3">
            <label class="form-label">Additional Message (Optional)</label>
            <textarea class="form-control" name="message" rows="3" placeholder="Write a short note to the employer..."></textarea>
          </div>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-success">Submit Application</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  document.getElementById('update_cv')?.addEventListener('change', function() {
    document.getElementById('newCvUpload').style.display = this.checked ? 'block' : 'none';
  });
</script>


                <form action="{{ route('jobseeker.jobs.save', $job->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-secondary">
                        <i class="bi bi-bookmark"></i> Save Job
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
