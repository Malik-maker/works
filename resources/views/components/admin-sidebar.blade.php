<nav class="pc-sidebar">
  <div class="navbar-wrapper">
    <div class="m-header">
      <a href="#" class="b-brand text-primary">
        <img src="../assets/images/logo-dark.svg" class="img-fluid logo-lg" alt="logo">
      </a>
    </div>

    <div class="navbar-content">
      <ul class="pc-navbar">
        {{-- Dashboard --}}
        <li class="pc-item">
          <a href="{{route('admin.dashboard') }}" class="pc-link">
            <span class="pc-micon"><i class="fa-solid fa-gauge-high"></i></span>
            <span class="pc-mtext">Dashboard</span>
          </a>
        </li>

        {{-- SUPERADMIN SEES EVERYTHING --}}
        @if(Auth::user()->role === 'superadmin')
          {{-- User Management --}}
          <li class="pc-item pc-caption">
            <label>User</label>
            <i class="fa-solid fa-users"></i>
          </li>

          <li class="pc-item">
            <a href="{{ route('admin.user.index')}}"  class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-id-card"></i></span>
              <span class="pc-mtext">Users</span>
            </a>
          </li>

          <li class="pc-item">
            <a href="{{ route('admin.typesofusers.index')}}"  class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-id-card"></i></span>
              <span class="pc-mtext">All Types of Users</span>
            </a>
          </li>

          

          <li class="pc-item">
            <a href="{{ route('admin.employers.index')}}" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-building-user"></i></span>
              <span class="pc-mtext">Employers</span>
            </a>
          </li>
 

          <li class="pc-item">
            <a href="{{ route('admin.jobseekers.index')}}" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-user-tie"></i></span>
              <span class="pc-mtext">Job Seekers</span>
            </a>
          </li>

          {{-- Accounts Management --}}
          <li class="pc-item pc-caption">
            <label>Payments</label>
            <i class="fa-solid fa-coins"></i>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-wallet"></i></span>
              <span class="pc-mtext">Transactions</span>
            </a>
          </li>

          {{-- Jobs --}}
          <li class="pc-item pc-caption">
            <label>Jobs</label>
            <i class="fa-solid fa-briefcase"></i>
          </li>
          <li class="pc-item">
            <a href="{{ route('admin.jobs.index')}}" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-briefcase"></i></span>
              <span class="pc-mtext">Manage Jobs</span>
            </a>
          </li>

          <li class="pc-item">    
            <a  href="{{ route('admin.companyjobs.index')}}" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-briefcase"></i></span>
              <span class="pc-mtext">Company Jobs</span>
            </a>
          </li>

          

          {{-- Skills --}}
          <li class="pc-item pc-caption">
            <label>Skills</label>
            <i class="fa-solid fa-book-open-reader"></i>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-book"></i></span>
              <span class="pc-mtext">Skill Courses</span>
            </a>
          </li>
        @endif

        {{-- JOB UPLOADER --}}
        @if(Auth::user()->role === 'job_uploader')
          <li class="pc-item pc-caption">
            <label>Jobs</label>
            <i class="fa-solid fa-briefcase"></i>
          </li>
          <li class="pc-item">
            <a href="{{route('admin.jobs.index')}}" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-upload"></i></span>
              <span class="pc-mtext">Post Jobs</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-list"></i></span>
              <span class="pc-mtext">Manage Jobs</span>
            </a>
          </li>
        @endif

        {{-- ACCOUNTANT --}}
        @if(Auth::user()->role === 'accountant')
          <li class="pc-item pc-caption">
            <label>Payments</label>
            <i class="fa-solid fa-coins"></i>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-money-bill"></i></span>
              <span class="pc-mtext">View Transactions</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-chart-line"></i></span>
              <span class="pc-mtext">Reports</span>
            </a>
          </li>
        @endif

        {{-- COURSE UPLOADER --}}
        @if(Auth::user()->role === 'course_uploader')
          <li class="pc-item pc-caption">
            <label>Skills</label>
            <i class="fa-solid fa-book-open"></i>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-upload"></i></span>
              <span class="pc-mtext">Upload Courses</span>
            </a>
          </li>
          <li class="pc-item">
            <a href="#" class="pc-link">
              <span class="pc-micon"><i class="fa-solid fa-list"></i></span>
              <span class="pc-mtext">Manage Courses</span>
            </a>
          </li>
        @endif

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
      </ul>
    </div>
  </div>
</nav>
