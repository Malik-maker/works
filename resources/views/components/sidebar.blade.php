<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="" class="b-brand text-primary">
        <!-- ========   Change your logo from here   ============ -->
        <img src="../assets/images/logo-dark.svg" class="img-fluid logo-lg" alt="logo">
      </a>
    </div>
    <div class="navbar-content">
      <ul class="pc-navbar">
        {{-- Dashboard --}}
     
        <li class="pc-item">
          <a href="{{ route('user.dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-gauge-high"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>
       
  

        {{-- Farm Management --}}
        <li class="pc-item pc-caption">
          <label>Jobs</label>
          <i class="fa-solid fa-seedling"></i>
        </li>

        @if(Auth::user()->role === 'employer')
        <li class="pc-item">
          <a href="{{ route('employer.jobs.index') }}" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-clipboard-list"></i></span>
            <span class="pc-mtext">Manage Jobs</span>
          </a>
        </li>

        <li class="pc-item">
          <a href="{{ route('employer.jobs.applicants.index') }}" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-clipboard-list"></i></span>
            <span class="pc-mtext">Applied Jobs</span>
          </a>
        </li>
        @endif
        @if(Auth::user()->role === 'job_seeker')
        <li class="pc-item">
          <a href="{{ route('jobseeker.jobs.index') }}" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-clipboard-list"></i></span>
            <span class="pc-mtext">Jobs</span>
          </a>
          </li>

          <li class="pc-item">
          <a href="{{route('jobseeker.jobs.saved')}}" class="pc-link">
            <span class="pc-micon"><i class="bi bi-bookmark-heart me-2"></i></span>
            <span class="pc-mtext">Saved Jobs</span>
          </a>
          </li>

          <li class="pc-item">
          <a href="{{ route('jobseeker.jobs.applied') }}" class="pc-link">
            <span class="pc-micon"><i class="bi bi-bookmark-heart me-2"></i></span>
            <span class="pc-mtext">My Applications</span>
          </a>
          </li>
          
        @endif
       
   
      


       
        <!-- <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-id-card"></i></span>
            <span class="pc-mtext">KYC</span>
          </a>
        </li> -->

        <!-- <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-headset"></i></span>
            <span class="pc-mtext">Support Center</span>
          </a>
        </li>

        <li class="pc-item">
          <a href="#" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-circle-question"></i></span>
            <span class="pc-mtext">FAQs</span>
          </a>
        </li> -->

        

        <!-- <li class="pc-item">
          <a href="{{ route('logout') }}" class="pc-link">
            <span class="pc-micon"> <i class="fa-solid fa-lock"></i></span>
            <span class="pc-mtext">Logout</span>
          </a>
        </li> -->

        

{{-- User --}}
        <li class="pc-item pc-caption">
          <label>User</label>
          <i class="fa-solid fa-users"></i>
        </li>

        <li class="pc-item">
          <a href="" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-user"></i></span>
            <span class="pc-mtext">Profile</span>
          </a>
        </li>

        {{-- Auth / Logout --}}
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

      </ul>
    </div>
  </div>
</nav>
