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


<div class="row">
    <div class="col-md-6 mb-3">
        <label>Company Name</label>
        <input type="text" name="company_name" class="form-control" value="{{ old('company_name', $employer->company_name ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Full Name</label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $employer->name ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ old('email', $employer->email ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" value="{{ old('phone', $employer->phone ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Industry</label>
        <input type="text" name="industry" class="form-control" value="{{ old('industry', $employer->industry ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Location</label>
        <input type="text" name="location" class="form-control" value="{{ old('location', $employer->location ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Country</label>
        <input type="text" name="country" class="form-control" value="{{ old('country', $employer->country ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Website</label>
        <input type="url" name="website" class="form-control" value="{{ old('website', $employer->website ?? '') }}">
    </div>
    <div class="col-md-6 mb-3">
        <label>Company Role</label>
        <input type="text" name="company_role" class="form-control" value="{{ old('company_role', $employer->company_role ?? '') }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label>Company Logo</label>
        <input type="file" name="company_logo" class="form-control">
        @if(!empty($employer->company_logo))
            <img src="{{ asset('storage/'.$employer->company_logo) }}" width="60" class="mt-2">
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label>Password</label>
        <input type="password" name="password" class="form-control">
    </div>
    <div class="col-md-6 mb-3">
        <label>Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control">
    </div>
</div>
