@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-success text-white">
            <h4 class="mb-0">{{ $employer->company_name }} - Profile</h4>
        </div>
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-3 text-center">
                    @if($employer->company_logo)
                        <img src="{{ asset('storage/'.$employer->company_logo) }}" alt="Company Logo" class="img-fluid rounded mb-2" style="max-width: 150px;">
                    @else
                        <img src="https://via.placeholder.com/150" alt="No Logo" class="img-fluid rounded mb-2">
                    @endif
                    <h5 class="text-success mt-2">{{ $employer->company_name }}</h5>
                    <p class="text-muted mb-0">{{ $employer->company_role }}</p>
                </div>
                <div class="col-md-9">
                    <table class="table table-borderless">
                        <tr>
                            <th>Contact Person:</th>
                            <td>{{ $employer->name }}</td>
                        </tr>
                        <tr>
                            <th>Email:</th>
                            <td>{{ $employer->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone:</th>
                            <td>{{ $employer->phone }}</td>
                        </tr>
                        <tr>
                            <th>Industry:</th>
                            <td>{{ $employer->industry }}</td>
                        </tr>
                        <tr>
                            <th>Location:</th>
                            <td>{{ $employer->location }}</td>
                        </tr>
                        <tr>
                            <th>Country:</th>
                            <td>{{ $employer->country }}</td>
                        </tr>
                        <tr>
                            <th>Website:</th>
                            <td>
                                @if($employer->website)
                                    <a href="{{ $employer->website }}" target="_blank">{{ $employer->website }}</a>
                                @else
                                    <em>No website</em>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Registered On:</th>
                            <td>{{ $employer->created_at->format('F d, Y h:i A') }}</td>
                        </tr>
                    </table>

                  
                    <div class="mt-3">
    <a href="{{ route('admin.employers.index') }}" class="btn btn-secondary">← Back</a>
    <a href="{{ route('admin.employers.edit', $employer->id) }}" class="btn btn-primary">Edit</a>
    <a href="{{ route('admin.employers.pdf', $employer->id) }}" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Download Profile PDF
    </a>
</div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
