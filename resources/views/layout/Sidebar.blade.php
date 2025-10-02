<nav id="sidebar" class="sidebar-wrapper">
  <div class="sidebar-profile">
    <img src="{{ asset('uploads/admins/'.Auth::user()->photo) }}" class="img-shadow img-3x me-3 rounded-5" alt="Hospital Admin Templates">
    <div class="m-0">
      <h5 class="mb-1 profile-name text-nowrap text-truncate">{{ Auth::user()->name }}</h5>
      <p class="m-0 small profile-name text-nowrap text-truncate">Dept Admin</p>
    </div>
  </div>
  <div class="sidebarMenuScroll">
    <ul class="sidebar-menu">
      <li class="{{ request()->routeIs('dashboard') ? 'active current-page' : '' }}">
        <a href="{{ route('dashboard') }}">
          <i class="ri-home-6-line"></i>
          <span class="menu-text">Dashboard</span>
        </a>
      </li>
      <li class="{{ request()->routeIs('contact') ? 'active current-page' : '' }}">
        <a href="{{ route('contact') }}">
        <i class="ri-nurse-line"></i>
          <span class="menu-text">Contacts</span>
        </a>
      </li>
      <li class="{{ request()->routeIs('change-password') ? 'active current-page' : '' }}">
        <a href="{{ route('change-password') }}">
        <i class="ri-nurse-line"></i>
          <span class="menu-text">Change Password</span>
        </a>
      </li>
    </ul>
  </div>

</nav>