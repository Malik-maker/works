@extends('layouts.admindashboard')

@section('content')
<div class="container">
    <h2 class="mb-4">User Details</h2>

    <div class="card">
        <div class="card-body">
            <h4 class="card-title">{{ $user->name }}</h4>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
            <p><strong>Company Name:</strong> {{ $user->company_name ?? 'N/A' }}</p>
            <p><strong>Country:</strong> {{ $user->country ?? 'N/A' }}</p>
            <p><strong>Website:</strong> 
                @if($user->website)
                    <a href="{{ $user->website }}" target="_blank">{{ $user->website }}</a>
                @else
                    N/A
                @endif
            </p>
            <p><strong>Company Role:</strong> {{ $user->company_role ?? 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $user->gender ?? 'N/A' }}</p>
            <p><strong>Date of Birth:</strong> {{ $user->date_of_birth ?? 'N/A' }}</p>
            <p><strong>Nationality:</strong> {{ $user->nationality ?? 'N/A' }}</p>
            <p><strong>Role in Company:</strong> {{ $user->role_in_company ?? 'N/A' }}</p>
            <p><strong>Industry:</strong> {{ $user->industry ?? 'N/A' }}</p>
            <p><strong>Location:</strong> {{ $user->location ?? 'N/A' }}</p>
            <p><strong>Role:</strong> {{ ucfirst($user->role) }}</p>
            <p><strong>Bio:</strong> {{ $user->bio ?? 'N/A' }}</p>

            @if($user->resume)
                <p><strong>Resume:</strong> 
                    <a href="{{ asset('storage/'.$user->resume) }}" target="_blank">View Resume</a>
                </p>
            @endif

            @if($user->company_logo)
                <p><strong>Company Logo:</strong></p>
                <img src="{{ asset('storage/'.$user->company_logo) }}" width="120" class="rounded" alt="Company Logo">
            @endif
        </div>
    </div>

    <div class="mt-3">
    <a href="{{ route('admin.employers.index') }}" class="btn btn-secondary">← Back</a>
   
    <a href="{{ route('admin.user.edit', $user->id) }}" class="btn btn-sm btn-primary">Edit</a>
    <a href="{{ route('admin.employers.pdf', $user->id) }}" class="btn btn-danger">
        <i class="fas fa-file-pdf"></i> Download Profile PDF
    </a>
</div>

</div>
@endsection
