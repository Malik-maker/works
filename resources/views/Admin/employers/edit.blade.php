@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">

    <h4>Edit Employer</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops! Something went wrong:</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('admin.employers.update', $employer->id) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Company Name</label>
                <input type="text" name="company_name" class="form-control" 
                       value="{{ old('company_name', $employer->company_name) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" 
                       value="{{ old('name', $employer->name) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" 
                       value="{{ old('email', $employer->email) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" 
                       value="{{ old('phone', $employer->phone) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Industry</label>
                <input type="text" name="industry" class="form-control" 
                       value="{{ old('industry', $employer->industry) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" 
                       value="{{ old('location', $employer->location) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Country</label>
                <input type="text" name="country" class="form-control" 
                       value="{{ old('country', $employer->country) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Website</label>
                <input type="url" name="website" class="form-control" 
                       value="{{ old('website', $employer->website) }}">
            </div>

            <div class="col-md-6 mb-3">
                <label>Company Role</label>
                <input type="text" name="company_role" class="form-control" 
                       value="{{ old('company_role', $employer->company_role) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Company Logo</label>
                <input type="file" name="company_logo" class="form-control">
                @if(!empty($employer->company_logo))
                    <img src="{{ asset('storage/'.$employer->company_logo) }}" 
                         alt="Company Logo" width="80" class="mt-2 rounded">
                @endif
            </div>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Update Employer</button>
        <a href="{{ route('admin.employers.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
