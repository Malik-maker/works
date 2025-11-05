@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <h4>Edit Job Seeker</h4>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Whoops!</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.jobseekers.update', $jobseeker->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $jobseeker->name) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $jobseeker->email) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $jobseeker->phone) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="Male" {{ $jobseeker->gender == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ $jobseeker->gender == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ $jobseeker->gender == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth', $jobseeker->date_of_birth) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nationality</label>
                <input type="text" name="nationality" class="form-control" value="{{ old('nationality', $jobseeker->nationality) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location', $jobseeker->location) }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Resume</label>
                <input type="file" name="resume" class="form-control">
                @if($jobseeker->resume)
                    <a href="{{ asset('storage/'.$jobseeker->resume) }}" target="_blank" class="d-block mt-2">View Current Resume</a>
                @endif
            </div>

            <div class="col-12 mb-3">
                <label>Bio</label>
                <textarea name="bio" class="form-control" rows="3">{{ old('bio', $jobseeker->bio) }}</textarea>
            </div>
        </div>

        <button class="btn btn-primary mt-3">Update Job Seeker</button>
        <a href="{{ route('admin.jobseekers.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
