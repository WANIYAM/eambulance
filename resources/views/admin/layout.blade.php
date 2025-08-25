<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  
  <title>@yield('title', config('app.name', 'Admin Dashboard'))</title>
  
  <link rel="shortcut icon" type="image/png" href="{{ asset('assets/images/logos/seodashlogo.png') }}" />
  {{-- <link rel="stylesheet" href="{{ asset('node_modules/simplebar/dist/simplebar.min.css') }}"> --}}
  <link rel="stylesheet" href="{{ asset('assets/css/styles.min.css') }}" />
  
  @stack('styles')
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="{{ route('admin.dashboard') }}" class="text-nowrap logo-img">
            <img src="{{ asset('assets/images/logos/logo-light.svg') }}" alt="{{ config('app.name') }}" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-6"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.ambulances.*') ? 'active' : '' }}" href="{{ route('admin.ambulances.map') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:home-smile-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Manage Ambulance</span>
              </a>
            </li>
            
            
            
            <li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('admin.ambulances.*') ? 'active' : '' }}" 
     href="{{ route('admin.ambulances.index') }}" aria-expanded="false">
    <span>
      <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
    </span>
    <span class="hide-menu">Ambulance Cost Types</span>
  </a>
</li>
            
           <li class="sidebar-item">
  <a class="sidebar-link {{ request()->routeIs('admin.drivers.*') ? 'active' : '' }}" 
     href="{{ route('admin.drivers.index') }}" aria-expanded="false">
    <span>
      <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
    </span>
    <span class="hide-menu">Driver/EMT</span>
  </a>
</li>

            
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.dispatch*') ? 'active' : '' }}" href="{{ route('dispatch.control') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Dispatch control</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.gallery*') ? 'active' : '' }}" href="{{ route('admin.gallery.index') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Gallery</span>
              </a>
            </li>

            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.feedback*') ? 'active' : '' }}" href="{{ route('admin.feedback.index') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Feedback</span>
              </a>
            </li>

           <li class="sidebar-item">
    <a class="sidebar-link {{ request()->routeIs('admin.emergency*') ? 'active' : '' }}" 
       href="{{ route('admin.emergency.index') }}" 
       aria-expanded="false">
        <span>
            <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
        </span>
        <span class="hide-menu">View All Requests</span>
    </a>
</li>

           
            <li class="sidebar-item">
              <a class="sidebar-link {{ request()->routeIs('admin.tracking*') ? 'active' : '' }}" href="{{ route('tracking.index') }}" aria-expanded="false">
                <span>
                  <iconify-icon icon="solar:layers-minimalistic-bold-duotone" class="fs-6"></iconify-icon>
                </span>
                <span class="hide-menu">Tracking</span>
              </a>
            </li>
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!-- Sidebar End -->
    
    <!-- Main wrapper -->
    <div class="body-wrapper">
      <!-- Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                <i class="ti ti-bell-ringing"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <img src="{{ Auth::user()->avatar ?? asset('assets/images/profile/user-1.jpg') }}" alt="User profile" width="35" height="35" class="rounded-circle">
@auth
  <span class="ms-2 d-none d-lg-inline-block">{{ Auth::user()->name }}</span>
@endauth
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <a href="#" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">My Profile</p>
                    </a>
                    <a href="#" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-mail fs-6"></i>
                      <p class="mb-0 fs-3">My Account</p>
                    </a>
                    <a href="#" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-list-check fs-6"></i>
                      <p class="mb-0 fs-3">My Tasks</p>
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-outline-primary mx-3 mt-2 d-block">
                          Logout
                      </button>
                    </form>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!-- Header End -->

      <!-- Main Content -->
      <div class="container-fluid">
        <!-- Page Title -->
         @yield('content')
        
        <!-- Flash Messages -->
        {{-- @include('admin.partials.flash') --}}
        
        <!-- Content Section -->
        
      </div>
      <!-- End Main Content -->
      
    </div>
    
  </div>

  <!-- Scripts -->
  <script src="{{ asset('assets/libs/jquery/dist/jquery.min.js') }}"></script>
  <script src="{{ asset('assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('assets/libs/simplebar/dist/simplebar.js') }}"></script>
  <script src="{{ asset('assets/js/sidebarmenu.js') }}"></script>
  <script src="{{ asset('assets/js/app.min.js') }}"></script>
  <script src="https://cdn.jsdelivr.net/npm/iconify-icon@1.0.8/dist/iconify-icon.min.js"></script>
  
  <!-- Page-specific scripts -->
  @stack('scripts')
  
  <script>
    // Toggle sidebar on mobile
    document.getElementById('headerCollapse').addEventListener('click', function() {
      document.querySelector('.left-sidebar').classList.toggle('open');
    });
    
    // Highlight active menu item
    document.addEventListener('DOMContentLoaded', function() {
      const currentUrl = window.location.href;
      const menuLinks = document.querySelectorAll('#sidebarnav a');
      
      menuLinks.forEach(link => {
        if (link.href === currentUrl) {
          link.classList.add('active');
          let parent = link.closest('.sidebar-item');
          if (parent) parent.classList.add('active');
        }
      });
    });
  </script>
</body>
</html>