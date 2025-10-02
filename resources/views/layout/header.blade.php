<div class="app-header d-flex align-items-center">

  <!-- Toggle buttons starts -->
  <div class="d-flex">
    <button class="toggle-sidebar">
      <i class="ri-menu-line"></i>
    </button>
    <button class="pin-sidebar">
      <i class="ri-menu-line"></i>
    </button>
  </div>
  <!-- Toggle buttons ends -->

  <!-- App brand starts -->
  <div class="app-brand ms-3">
    <a href="index-2.html" class="d-lg-block d-none">
       <h1>Contact Page</h1>
    </a>
   
  </div>
  <div class="header-actions">
    <div class="dropdown ms-2">
      <a id="userSettings" class="dropdown-toggle d-flex align-items-center" href="#!" role="button"
        data-bs-toggle="dropdown" aria-expanded="false">
        <div class="avatar-box">JB<span class="status busy"></span></div>
      </a>
      <div class="dropdown-menu dropdown-menu-end shadow-lg">
        <div class="px-3 py-2">
          <h6 class="m-0">{{ Auth::user()->name }}</h6>
        </div>
        <div class="mx-3 my-2 d-grid">
          <a href="{{ route('logout') }}" class="btn btn-danger"
          onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
          Logout
        </a>
        </div>
        <form id="logout-form" action="{{ route('logout') }}" method="GET" class="d-none">
          @csrf
        </form>
      </div>
    </div>
  </div>
</div>