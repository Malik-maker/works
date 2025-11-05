@extends('layouts.admindashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Dashboard</h1>

    <div class="card p-3 shadow-sm">
        <h5>Welcome, {{ Auth::user()->name }}!</h5>
        <p>Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong></p>

        {{-- Role-based content --}}
        @if(Auth::user()->role === 'superadmin')
            <p>You have full access to manage all modules.</p>
        @elseif(Auth::user()->role === 'job_uploader')
            <p>You can upload and manage job postings.</p>
        @elseif(Auth::user()->role === 'accountant')
            <p>You can manage payments and transactions.</p>
        @elseif(Auth::user()->role === 'course_uploader')
            <p>You can upload and manage skill courses.</p>
        @endif
    </div>
</div>
@endsection
