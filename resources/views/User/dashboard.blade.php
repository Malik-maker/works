@extends('layouts.dashboard')

@section('content')
<div class="container">
    <h1 class="mb-4">User Dashboard</h1>

    <div class="card p-3 shadow-sm">
        <h5>Welcome, {{ Auth::user()->name }}!</h5>
        <p>Role: <strong>{{ ucfirst(Auth::user()->role) }}</strong></p>

        @if(Auth::user()->role === 'job_seeker')
            <p>Browse jobs, apply, and manage your CV.</p>
        @elseif(Auth::user()->role === 'employer')
            <p>Post jobs and review applicants.</p>
        @else
            <p>Update your profile to get started.</p>
        @endif
    </div>

    {{-- LOGOUT --}}
        <li class="pc-item pc-caption">
          <label>Authentication</label>
          <i class="fa-solid fa-lock"></i>
        </li>
        <li class="pc-item">
          <a href="#" class="pc-link"
             onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
              <span class="pc-micon"><i class="fa-solid fa-right-from-bracket"></i></span>
              <span class="pc-mtext">Logout</span>
          </a>
          <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
              @csrf
          </form>
        </li>
</div>
@endsection
