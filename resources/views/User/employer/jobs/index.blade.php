@extends('layouts.dashboard')

@section('content')
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4>Your Job Posts</h4>
    <div>
      <a href="{{ route('employer.jobs.create') }}" class="btn btn-success">+ New Job</a>
    </div>
  </div>

  {{-- flash --}}
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  {{-- simple filters/search --}}
  <form class="row g-2 mb-3" method="GET" action="{{ route('employer.jobs.index') }}">
    <div class="col-md-4">
      <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title, location...">
    </div>
    <div class="col-md-3">
      <select name="job_type" class="form-control">
        <option value="">All types</option>
        <option value="full_time" @if(request('job_type')=='full_time') selected @endif>Full Time</option>
        <option value="part_time" @if(request('job_type')=='part_time') selected @endif>Part Time</option>
        <option value="remote" @if(request('job_type')=='remote') selected @endif>Remote</option>
        <option value="internship" @if(request('job_type')=='internship') selected @endif>Internship</option>
        <option value="contract" @if(request('job_type')=='contract') selected @endif>Contract</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="status" class="form-control">
        <option value="">Any status</option>
        <option value="active" @if(request('status')=='active') selected @endif>Active</option>
        <option value="draft" @if(request('status')=='draft') selected @endif>Draft</option>
        <option value="closed" @if(request('status')=='closed') selected @endif>Closed</option>
      </select>
    </div>
    <div class="col-md-3">
      <button class="btn btn-outline-primary">Filter</button>
      <a href="{{ route('employer.jobs.index') }}" class="btn btn-link">Reset</a>
    </div>
  </form>

  @if($jobs->count())
    <div class="table-responsive">
      <table class="table table-striped">
        <thead>
          <tr>
            <th>#</th>
            <th>Title</th>
            <th>Category</th>
            <th>Type</th>
            <th>Location</th>
            <th>Posted</th>
            <th>Deadline</th>
            <th>Status</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          @foreach($jobs as $i => $job)
            <tr>
              <td>{{ $jobs->firstItem() + $i }}</td>
              <td>{{ $job->job_title }}</td>
              <td>{{ $job->category->name ?? '—' }}</td>
              <td>{{ ucfirst(str_replace('_',' ',$job->job_type)) }}</td>
              <td>{{ $job->location ?? '—' }}</td>
              <td>{{ $job->created_at->diffForHumans() }}</td>
              <td>{{ $job->deadline ?? '—' }}</td>
              <td>{{ ucfirst($job->status) }}</td>
              <td class="text-end">
                <a href="{{ route('employer.jobs.edit',$job->id) }}" class="btn btn-sm btn-primary">Edit</a>

                <form action="{{ route('employer.jobs.destroy',$job->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('Delete this job?');">
                  @csrf @method('DELETE')
                  <button class="btn btn-sm btn-danger">Delete</button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $jobs->links() }}
    </div>
  @else
    <div class="alert alert-info">You have not posted any jobs yet.</div>
  @endif
</div>
@endsection
