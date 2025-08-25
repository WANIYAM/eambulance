<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>@yield('title', 'MeduLance')</title>

  <!-- Core CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>

  <!-- Animate.css -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- AOS (Animate On Scroll) -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

  <style>
    body { 
      font-family: 'Inter', sans-serif; 
      background-color: #fff;
      color:#000;
    }
    
    /* Logo text */
    .logo-text { 
      color: #00bfff; 
      font-weight:600; 
      font-size:28px; 
      user-select:none; 
    }
    
    /* Header and Navigation */
    header {
      background: #fff;
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
      padding: 10px 0;
    }
    
    nav ul {
      list-style: none;
      display: flex;
      align-items: center;
      margin: 0;
      padding: 0;
      flex-wrap: wrap;
    }
    
    nav ul li {
      margin: 0 8px;
    }
    
    nav ul li a {
      color: #000;
      text-decoration: none;
      font-weight: 500;
      font-size: 18px;
      padding: 10px 15px;
      border-radius: 8px;
      transition: all 0.3s ease;
      display: block;
    }
    
    nav ul li a:hover {
      color: #00bfff;
      background-color: rgba(0, 191, 255, 0.1);
    }
    
    /* Buttons */
    .btn-pink {
      background-color: #f91c57 !important; 
      color: #fff !important;
      font-weight: 700 !important; 
      text-transform: uppercase;
      font-size: 19px !important; 
      height: 55px; 
      border-radius: 9px !important;
      padding: 0.625rem 1.25rem !important; 
      transition: background-color .3s ease, transform .18s ease !important;
      position: relative; 
      overflow: hidden; 
      isolation: isolate;
    }
    
    .btn-pink:hover { 
      background-color: #e1154a !important; 
    }
    
    .btn-pink:active { 
      transform: translateY(1px) scale(.98); 
    }
    
    .btn-outline-pink {
      border: 3px solid #f91c57 !important; 
      color: #f91c57 !important;
      font-weight: 700 !important; 
      text-transform: uppercase;
      font-size: 19px !important; 
      height: 55px; 
      width: 120px; 
      border-radius: 9px !important;
      transition: border-color .3s ease, color .3s ease, transform .18s ease !important;
    }
    
    .btn-outline-pink:hover { 
      color: #00bfff !important; 
      border-color: #00bfff !important; 
    }
    
    .btn-outline-pink:active { 
      transform: translateY(1px) scale(.98); 
    }
    
    /* Active link indicator */
    nav ul li a::after {
      content: '';
      position: absolute;
      bottom: -5px;
      left: 50%;
      width: 0;
      height: 3px;
      background: #f91c57;
      transition: all 0.3s ease;
      transform: translateX(-50%);
      border-radius: 2px;
    }
    
    nav ul li a:hover::after {
      width: 70%;
    }
    
    /* Responsive design */
    @media (max-width: 992px) {
      nav ul {
        justify-content: center;
      }
      
      header {
        padding: 15px 0;
      }
    }
    
    @media (max-width: 768px) {
      nav ul {
        flex-direction: column;
        align-items: center;
      }
      
      nav ul li {
        margin: 8px 0;
        width: 100%;
        text-align: center;
      }
      
      nav ul li a {
        padding: 12px;
      }
      
      .btn-outline-pink {
        width: 100%;
        margin: 10px 0;
      }
    }
  </style>
  
  @stack('styles')
</head>
<body class="bg-white">
  <!-- Header -->
  <header class="container-fluid d-flex align-items-center justify-content-between py-3" data-aos="fade-down">
    <div class="d-flex align-items-center gap-1" data-aos="fade-right" data-aos-delay="100">
      <img alt="MeduLance logo" height="50" src="{{('images/logo.png') }}" width="50"/>
      <span class="logo-text">MeduLance</span>
    </div>
 <nav>
  <ul>
    @auth
      {{-- Show User Menu if role = user --}}
      @if(Auth::user()->role === 'user')
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('emergency.request') }}">Emergency Request</a></li>
        <li><a href="{{ route('user.medical-info') }}">Medical Info</a></li>
        <li><a href="{{ route('firstaid') }}">First Aid</a></li>
        <li><a href="{{ route('user.requests') }}">My Requests</a></li>
        <li><a href="{{ route('tracking.index') }}">track ambulance</a></li>

        <li>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-outline-pink">Logout</button>
          </form>
        </li>
      @endif
    @else
      {{-- Show Guest Menu --}}
      <li><a href="{{ route('home') }}">Home</a></li>
      <li><a href="{{ route('about') }}">About</a></li>
      <li><a href="{{ route('ambulances.public') }}">Ambulances</a></li>
      <li><a href="{{ route('home.drivers') }}">Driver</a></li>
      <li><a href="{{ route('gallery') }}">Image Gallery</a></li>
      <li><a href="{{ route('contact') }}">Contact us</a></li>
      <li><a href="{{ route('firstaid') }}">First Aid</a></li>
      <li>
        <a href="{{ route('guest.request') }}" class="btn btn-outline-pink">guest</a>
      </li>
      <li>
        <a href="{{ route('login') }}" class="btn btn-outline-pink">Login</a>
      </li>
    @endauth
  </ul>
</nav>


  </header>

  <!-- Main Content -->
  <main class="container mt-4">
    @yield('content')
  </main>

  <!-- Footer (optional - you can add a footer section if needed) -->
  @hasSection('footer')
    <footer>
      @yield('footer')
    </footer>
  @endif

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 900,
      easing: 'ease-out-cubic',
      once: true,
      offset: 80
    });

    // Reveal on scroll function (if needed on the page)
    @if(View::hasSection('scroll-reveal'))
    const revealElements = document.querySelectorAll('.feature-card, .app-features-title, .app-features-text');
    window.addEventListener('scroll', checkReveal);
    checkReveal();

    function checkReveal() {
      const triggerBottom = window.innerHeight * 0.85;
      revealElements.forEach(el => {
        const boxTop = el.getBoundingClientRect().top;
        if(boxTop < triggerBottom) {
          el.classList.add('show');
        }
      });
    }
    @endif
  </script>
  
  @stack('scripts')
</body>
</html>