@include('layout.head')
    <!-- Loading ends -->

    <!-- Page wrapper starts -->
    <div class="page-wrapper">
      @include('layout.header')
      <div class="main-container">
        @include('layout.Sidebar')
        <!-- Sidebar wrapper ends -->

        <!-- App container starts -->
        <div class="app-container">
          <div class="app-body">
           @yield('section')
          </div>
        </div>
        <!-- App container ends -->

      </div>
      <!-- Main container ends -->

    </div>
    <!-- Page wrapper ends -->

    <!-- *************
			************ JavaScript Files *************
		************* -->
    <!-- Required jQuery first, then Bootstrap Bundle JS -->


    <!-- *************
			************ Vendor Js Files *************
		************* -->

    <!-- Overlay Scroll JS -->
  @include('layout.footer')