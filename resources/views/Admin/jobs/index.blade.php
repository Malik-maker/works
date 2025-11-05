@extends('layouts.admindashboard')

@section('content')
<style>
  /* === Color Palette ===
     Blue-black: #0b132b
     Accent blue: #1d4ed8
     Light blue gradient: #1e3a8a → #3b82f6
     White for contrast
  */

  .jobs-wrapper {
    background: #ffffff;
    border-radius: 18px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
    padding: 30px;
    animation: fadeIn 0.5s ease-in-out;
  }

  h2.page-title {
    font-weight: 700;
    color: #0b132b;
    font-size: 1.6rem;
    letter-spacing: 0.5px;
  }

  /* === Buttons === */
  .btn-main {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    border: none;
    border-radius: 10px;
    font-weight: 600;
    padding: 10px 20px;
    color: #fff;
    box-shadow: 0 4px 10px rgba(59, 130, 246, 0.3);
    transition: all 0.3s ease;
  }

  .btn-main:hover {
    background: linear-gradient(135deg, #3b82f6, #1e3a8a);
    transform: translateY(-2px);
  }

  .btn-warning {
    background: #facc15;
    border: none;
    color: #0b132b;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 0.85rem;
    transition: 0.3s;
  }

  .btn-warning:hover {
    background: #eab308;
  }

  .btn-danger {
    background: #ef4444;
    border: none;
    border-radius: 8px;
    padding: 6px 12px;
    font-size: 0.85rem;
    transition: 0.3s;
  }

  .btn-danger:hover {
    background: #dc2626;
  }

  /* === Table Design === */
  .table {
    border-collapse: separate;
    border-spacing: 0 10px;
  }

  .table thead {
    background: linear-gradient(135deg, #1e3a8a, #3b82f6);
    color: #fff;
    border-radius: 12px;
  }

  .table thead th {
    font-weight: 600;
    padding: 14px;
    border: none;
    text-transform: uppercase;
    font-size: 0.85rem;
    letter-spacing: 0.5px;
  }

  .table tbody tr {
    background: #f9fafc;
    border-radius: 10px;
    transition: all 0.25s ease-in-out;
  }

  .table tbody tr:hover {
    background: #e0e7ff;
    transform: scale(1.01);
  }

  .table td {
    padding: 14px;
    vertical-align: middle;
    border-top: none;
    color: #111827;
  }

  .badge {
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 6px 10px;
  }

  .badge.bg-type {
    background-color: rgba(59, 130, 246, 0.1);
    color: #1e3a8a;
  }

  /* === Pagination === */
  .pagination {
    justify-content: center;
    margin-top: 20px;
  }

  .page-link {
    color: #1e3a8a;
    border-radius: 8px;
    margin: 0 4px;
    border: none;
    font-weight: 500;
  }

  .page-item.active .page-link {
    background-color: #1e3a8a;
    color: white;
  }

  /* === Alert === */
  .alert {
    border-radius: 12px;
    font-size: 0.95rem;
  }

  /* === Animation === */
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

<div class="container py-4">
  <div class="jobs-wrapper">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2 class="page-title">All Posted Jobs</h2>
      <a href="{{ route('admin.jobs.create') }}" class="btn btn-main">+ Post New Job</a>
    </div>

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table align-middle">
        <thead>
          <tr>
            <th>Job Title</th>
            <th>Company</th>
            <th>Category</th>
            <th>Industry</th>
            <th>Location</th>
            <th>Job Type</th>
            <th>Posted</th>
            <th>Deadline</th>
            <th class="text-center">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($jobs as $job)
            <tr>
              <td><strong>{{ $job->job_title }}</strong></td>
              <td>{{ $job->company_name }}</td>
              <td>{{ $job->category->name ?? 'N/A' }}</td>
              <td>{{ $job->industry->name ?? 'N/A' }}</td>
              <td>{{ $job->location }}</td>
              <td><span class="badge bg-type">{{ $job->job_type }}</span></td>
              <td>{{ $job->created_at->diffForHumans() }}</td>
              <td>{{ \Carbon\Carbon::parse($job->deadline)->format('M d, Y') }}</td>
              <td class="text-center">
                <div class="d-flex gap-2 justify-content-center">
                  <a href="{{ route('admin.jobs.edit', $job->id) }}" class="btn btn-sm btn-warning">Edit</a>
                  <form action="{{ route('admin.jobs.destroy', $job->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this job?')">Delete</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" class="text-center text-muted py-4">
                No jobs found.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $jobs->links() }}
    </div>
  </div>
</div>
@endsection


