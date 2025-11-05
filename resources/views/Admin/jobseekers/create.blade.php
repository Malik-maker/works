@extends('layouts.admindashboard')

@section('content')
<div class="container mt-4">
    <h4>Add Job Seeker</h4>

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

    <form action="{{ route('admin.jobseekers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6 mb-3">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender')=='Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender')=='Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender')=='Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>

            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="date_of_birth" class="form-control" value="{{ old('date_of_birth') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Nationality</label>
                <input type="text" name="nationality" class="form-control" value="{{ old('nationality') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Location</label>
                <input type="text" name="location" class="form-control" value="{{ old('location') }}" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Resume (PDF, DOC, DOCX)</label>
                <input type="file" name="resume" class="form-control">
            </div>

            <div class="col-md-6 mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <div class="col-md-6 mb-3">
                <label>Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>

            <div class="col-12 mb-3">
                <label>Bio</label>
                <textarea name="bio" class="form-control" rows="3">{{ old('bio') }}</textarea>
            </div>
        </div>

        <button class="btn btn-success mt-3">Save Job Seeker</button>
        <a href="{{ route('admin.jobseekers.index') }}" class="btn btn-secondary mt-3">Cancel</a>
    </form>
</div>
@endsection
