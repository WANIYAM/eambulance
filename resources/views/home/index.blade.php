<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>MeduLance</title>

  <!-- Core CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>

  <!-- Animate.css (optional, already there for utility) -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- AOS (Animate On Scroll) -->
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

  <style>
    body { font-family: 'Inter', sans-serif; }

    /* Scrollbar */
    html ::-webkit-scrollbar-track { background: transparent; }
    html ::-webkit-scrollbar-thumb { background: #00bfff; border-radius: 10px; }
    html ::-webkit-scrollbar-thumb:hover { background-color: #f91c57; }
    html ::-webkit-scrollbar { width: 10px; }

    /* Buttons */
    .btn-pink {
      background-color: #f91c57 !important; color: #fff !important;
      font-weight: 700 !important; text-transform: uppercase;
      font-size: 19px !important; height: 55px; border-radius: 9px !important;
      padding: 0.625rem 1.25rem !important; transition: background-color .3s ease, transform .18s ease !important;
      position: relative; overflow: hidden; isolation: isolate;
    }
    .btn-pink:hover { background-color: #e1154a !important; }
    .btn-pink:active { transform: translateY(1px) scale(.98); }
    /* Shine sweep on hover */
    .btn-pink::after{
      content:""; position:absolute; inset:0 auto 0 -150%;
      width:50%; transform:skewX(-20deg);
      background: linear-gradient(90deg, rgba(255,255,255,0) 0%, rgba(255,255,255,.45) 50%, rgba(255,255,255,0) 100%);
      transition:left .6s;
    }
    .btn-pink:hover::after{ left: 150%; }

    .btn-outline-pink{
      border:3px solid #f91c57 !important; color:#f91c57 !important;
      font-weight:700 !important; text-transform:uppercase;
      font-size:19px !important; height:55px; width:120px; border-radius:9px !important;
      transition: border-color .3s ease, color .3s ease, transform .18s ease !important;
    }
    .btn-outline-pink:hover{ color:#00bfff !important; border-color:#00bfff !important; }
    .btn-outline-pink:active{ transform: translateY(1px) scale(.98); }

    .btn.B{ background-color:#f91c57 !important; margin-left:-90px; border-radius:9px !important;         transition: none !important; }
    .btn.B:hover{ background-color:#e1154a !important; letter-spacing: normal !important;  transition: none !important;
}
    .btn.B:focus{ background-color:#00bfff !important; }

    a.nav-link{ color:#000; font-weight:500; font-size:20px; }
    a.nav-link:hover{ text-decoration:none; color:#00bfff; }

    h1{
      font-weight:700 !important; font-size:40px !important;
      line-height:2.25rem; color:#000 !important; text-align:center !important;
    }
    .h2{ color:#00bfff !important; font-weight:600 !important; font-size:30px !important; margin-bottom:1.5rem; text-align:center !important; }
    p.lead{ color:#707070 !important; font-size:21px !important; margin-bottom:2rem !important; margin-top:20px; text-align:center; font-weight:400; line-height:1.5rem; }

    .phone-btn{
      border:3px solid #f91c57 !important; color:#f91c57; font-weight:700 !important; text-transform:uppercase;
      font-size:19px !important; height:55px; border-radius:5px !important; padding:0.625rem 1.25rem !important;
      display:flex; align-items:center; justify-content:center; gap:.5rem !important; transition: all .3s ease !important; width:100%; text-decoration:none;
    }
    .phone-btn:hover{ border:3px solid #00bfff !important; color:#00bfff; text-decoration:none; }
    /* Ring animation on icon */
    .phone-btn i {
  transform: rotate(90deg);
}

.phone-btn:hover i {
  animation: ring 1s ease-in-out infinite;
}

@keyframes ring {
  0%, 100% { transform: rotate(90deg); }
  20% { transform: rotate(102deg); }
  40% { transform: rotate(80deg); }   
  60% { transform: rotate(98deg); }   
  80% { transform: rotate(84deg); }
}

    .logo-text{ color:#00bfff; font-weight:600; font-size:28px; user-select:none; }

    /* Hero scene */
    .ambulance-scene{ max-width:500px; height:500px; overflow:hidden; position:relative; }
    .sky{ background: linear-gradient(to bottom, #CDEEFA, #FFFFFF); position:absolute; top:40px; left:0; width:100%; height:200px; z-index:1; }
    .clouds{ display:flex; animation: moveClouds 40s linear infinite; }
    .clouds img{ height:100%; margin-right:20px; opacity:.9; }
    .sun{ position:absolute; top:10px; right:15%; }
    .sun img{ width:60px; animation: pulseSun 4s ease-in-out infinite; }
    .city{ position:absolute; top:40px; left:0; width:100%; height:200px; animation: moveCity 20s linear infinite; z-index:2; }
    .buildings{ display:flex; height:100%; }
    .buildings img{ height:100%; margin-right:10px; }
    .ambulance{ position:absolute; top:50%; left:40%; transform:translate(-50%, -50%); width:80%; height:60%; z-index:5; }
    .ambulance iframe{ width:100%; height:100%; border:none; background:transparent; }

    @keyframes moveCity{ 0%{ transform: translateX(0);} 100%{ transform: translateX(-50%);} }
    @keyframes moveClouds{ 0%{ transform: translateX(0);} 100%{ transform: translateX(-50%);} }
    @keyframes pulseSun{ 0%{ transform: scale(1); opacity:.9;} 50%{ transform: scale(1.05); opacity:1;} 100%{ transform: scale(1); opacity:.9;} }

    /* Why choose us images */
    .icon-text{ min-width:180px; max-width:280px; }
    .img-top-left{
      width:400px; height:240px; border-radius:1rem; position:absolute !important;
      box-shadow: 0 0 1px 6px #fff !important; top:-90px; left:-200px; object-fit:cover !important; z-index:1 !important;
    }
    .img-bottom-right{
      width:500px; height:300px; border-radius:1rem; top:65px; box-shadow: 0 0 1px 6px #fff !important;
      object-fit:cover !important; position:relative !important; z-index:0 !important;
    }
    
    .btn-pink:hover,
    .phone-btn:hover,
    .btn-book:hover {
      letter-spacing: 4px;
      transition: letter-spacing 0.4s ease-in-out;
    }
    .btn-pink,
    .phone-btn,
    .btn-book {
      transition: all 0.4s ease-in-out;
    }

     .btn-book {
      position: relative;
      bottom: -40px;
      left: 35%;
      transform: translateX(-50%);
      background-color: #ec1c58 !important;
      border: none;
      font-weight: 700;
      padding: 0.75rem 2.5rem;
      border-radius: 0.375rem;
      width: 350px !important;
      color: #fff;
      font-size: 20px;
      z-index: 2;
      box-shadow: 0 0 1px 6px #fff !important;
      transition: transform 0.4s ease-in-out, box-shadow 0.4s ease-in-out, background-color 0.4s ease-in-out;
      animation: pulse 2.5s infinite ease-in-out;
    }

    .btn-book:hover {
      background-color: #c31548;
      color: #fff;
      transform: translateX(-50%) translateY(-3px) scale(1.07);
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
    }

    /* Smooth breathing animation */
    @keyframes pulse {
      0% {
        transform: translateX(-50%) scale(1);
        box-shadow: 0 0 1px 6px #fff;
      }
      50% {
        transform: translateX(-50%) scale(1.06);
        box-shadow: 0 0 15px 8px rgba(255, 255, 255, 0.8);
      }
      100% {
        transform: translateX(-50%) scale(1);
        box-shadow: 0 0 1px 6px #fff;
      }
    }

    .svg-pink, .svg-blue{ stroke-dasharray: 4 4; stroke-linecap:round; stroke-linejoin:round; stroke-width:2; position:absolute; fill:none; z-index:0; }

    /* Features (icons row) */
    .features-container{
      max-width:960px; margin:auto; margin-top:-230px; display:flex; flex-wrap:wrap; justify-content:space-between; gap:1.5rem 0;
    }
    .feature-box{
      display:flex; align-items:center; flex:1 1 calc(50% - 1rem); padding:10px; transition: transform .3s ease, box-shadow .3s ease;
      border-radius:12px;
    }
    .feature-box:hover{ transform: translateY(-6px); box-shadow: 0 10px 24px rgba(0,0,0,.08); }
    .feature-box i{
      font-size:50px; color:#00bfff; background:#fff; padding:12px; border-radius:50%; margin-right:12px; box-shadow: 0 4px 6px rgba(0,0,0,.1);
      transition: transform .3s ease;
    }
    .feature-box:hover i{ transform: scale(1.08) rotate(2deg); }
    .feature-box p{ font-size:19px; margin:0; color:#000; line-height:1.25rem; font-weight:600; }

    /* Float effect for small decorative images */
    .float-y{ animation: floatY 6s ease-in-out infinite; }
    @keyframes floatY{ 0%,100%{ transform: translateY(0);} 50%{ transform: translateY(-10px);} }

    /* Feature Cards */
    .feature-card {
      background: #fff;
      border-radius: 0.75rem;
      box-shadow: 0 4px 12px rgba(255, 60, 127, 0.08);
      padding: 1.8rem;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      height: 100%;
      cursor: auto;
      opacity: 0;
      transform: translateY(40px);
      transition: all 0.6s ease-in-out;
    }
    .feature-card.show {
      opacity: 1;
      transform: translateY(0);
    }
    .feature-card:hover {
      transform: translateY(-10px) scale(1.02);
      box-shadow: 0 6px 20px rgba(255, 60, 127, 0.2);
    }
    
    /* Feature Text */
    .feature-title {
      font-weight: 600 !important;
      font-size: 25px;
      color: #000;
      margin-bottom: 0.5rem;
    }
    .feature-text {
      color: #6b7280 !important;
      font-size: 20px;
      line-height: 1.9rem;
    }

    /* Icon Wrapper */
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon1{
      margin-top: -170px;
    }
    .icon1 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon1 {
      color: #ff3c7f;
    }
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon2{
      margin-top: -174px;
    }
    .icon2 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon2 {
      color: #ff3c7f;
    }
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon3{
      margin-top: -180px;
    }
    .icon3 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon3 {
      color: #ff3c7f;
    }
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon4{
      margin-top: -180px;
    }
    .icon4 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon4 {
      color: #ff3c7f;
    }
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon5{
      margin-top: -200px;
    }
    .icon5 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon5 {
      color: #ff3c7f;
    }
    .feature-icon-wrapper {
      text-align: right;
    }
    .feature-icon-wrapper .icon6{
      margin-top: -190px;
    }
    .icon6 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.3s, color 0.3s;
    }
    .feature-card:hover .icon6 {
      color: #ff3c7f;
    }

    /* App Info */
    .app-features-title {
      font-weight: 800 !important;
      font-size: 40px;
      color: #000;
      margin-bottom: 1rem;
      opacity: 0;
      transform: translateX(-40px);
      transition: all 0.6s ease-in-out;
    }
    .app-features-title.show {
      opacity: 1;
      transform: translateX(0);
    }

    .app-features-text {
      color: #6b7280 !important;
      font-size: 20px;
      opacity: 0;
      transform: translateX(-40px);
      transition: all 0.7s ease-in-out 0.2s;
    }
    .app-features-text.show {
      opacity: 1;
      transform: translateX(0);
    }

    /* Icon Animation */
    .icon1, .icon2, .icon3, .icon4, .icon5, .icon6 {
      font-size: 50px;
      color: #ec1c58;
      margin-left: 60px;
      transition: transform 0.4s ease, color 0.3s;
      transform: scale(0.8);
      opacity: 0;
    }
    .feature-card.show .icon1,
    .feature-card.show .icon2,
    .feature-card.show .icon3,
    .feature-card.show .icon4,
    .feature-card.show .icon5,
    .feature-card.show .icon6 {
      transform: scale(1);
      opacity: 1;
    }
    .feature-card:hover i {
      transform: rotate(10deg) scale(1.2);
      color: #ff3c7f;
    }

    /* App Features Section */
    .app-features-section {
      background-color: #fff0f3;
      margin-top: 150px;
    }

    /* Reduced motion preference */
    @media (prefers-reduced-motion: reduce){
      *{ animation-duration:.001ms !important; animation-iteration-count:1 !important; transition-duration: .001ms !important; scroll-behavior:auto !important;}
    }

    @media (max-width: 768px) {
      .app-features-text { max-width: 100%; }
    }
        body { 
      font-family: 'Inter', sans-serif; 
      background-color: #fff;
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
</head>
<body class="bg-white">
  <!-- Header -->
  <header class="container-fluid d-flex align-items-center justify-content-between py-3" data-aos="fade-down">
    <div class="d-flex align-items-center gap-2" data-aos="fade-right" data-aos-delay="100">
      <img alt="MeduLance logo" height="50" src="images/logo.png" width="50"/>
      <span class="logo-text">MeduLance</span>
    </div>
    <nav>
  <ul>
    <li><a href="{{ route('home') }}">Home</a></li>
    <li><a href="{{ route('about') }}">About</a></li>
    <li><a href="{{ route('ambulances.public') }}">Ambulances</a></li>
    <li><a href="{{ route('home.drivers') }}">Driver</a></li>
    <li><a href="{{ route('gallery') }}">Image Gallery</a></li>
    <li><a href="{{ route('contact') }}">Contact us</a></li>

    @auth
      @if(Auth::user()->role === 'user')
        <li><a href="{{ route('emergency.request') }}">Emergency Request</a></li>
        <li><a href="{{ route('user.medical-info') }}">Medical Info</a></li>
        <li><a href="{{ route('user.feedback_form') }}">Feedback</a></li>
      @endif

      <!-- Logout -->
      <li>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-pink">Logout</button>
        </form>
      </li>
    @else
      <!-- Guest Options -->
      <li>
        <a href="{{ route('guest.request') }}" class="btn btn-outline-pink ">Guest</a>
      </li>
      <li>
        <a href="{{ route('login') }}" class="btn btn-outline-pink">Login</a>
      </li>
    @endauth
  </ul>
</nav>


    
  </header>

  <!-- Hero -->
  <main class="container d-flex flex-column flex-md-row align-items-center justify-content-between gap-4 py-5">
    <section data-aos="fade-right">
      <img src="images/dotted-lines.svg" alt="" class="float-y" style="margin-left:-170px; height:400px; margin-top:10px;">
    </section>

    <section class="text-md-start" style="max-width:450px; margin-left:-150px;" data-aos="fade-up" data-aos-delay="100">
      <h1 data-aos="fade-up">24/7 Emergency Ambulance Care with Medulance</h1>
      <h2 class="h2" data-aos="fade-up" data-aos-delay="100">For Emergency Medical Service</h2>
      <p class="lead" data-aos="fade-up" data-aos-delay="200">
        Help / Rescues the Patient in case of the Emergency situation by doing just a click. Medulance Ambulance comes right in front of the door for help.
      </p>
      <button class="btn btn-pink w-100 mb-3" data-aos="zoom-in">BOOK NOW</button>
      <p class="text-center mb-3" style="color:#707070; font-size:20px; font-weight:600;" data-aos="fade-in" data-aos-delay="50">or</p>
      <p class="text-center mb-3" style="color:#000; font-weight:600; font-size:20px;" data-aos="fade-in" data-aos-delay="100">Call Our Assistance</p>
      <a class="phone-btn" href="tel:+918882978888" data-aos="zoom-in" data-aos-delay="150">
        <i class="fas fa-phone-alt"></i> +91 88829 78888
      </a>
    </section>

    <section class="ambulance-scene flex-grow-1 position-relative" data-aos="zoom-in-left" data-aos-delay="150">
      <!-- Sky with Moving Clouds -->
      <div class="sky">
        <div class="clouds">
          <img src="images/cloud.svg" alt="cloud">
          <img src="images/cloud.svg" alt="cloud">
          <img src="images/cloud.svg" alt="cloud">
        </div>
        <div class="sun">
          <img src="images/sun.png" alt="sun" class="img-fluid">
        </div>
      </div>
      <!-- City -->
      <div class="city">
        <div class="buildings">
          <img src="images/building.svg" alt="building">
          <img src="images/building.svg" alt="building">
          <img src="images/building.svg" alt="building">
        </div>
      </div>
      <!-- Lottie Ambulance -->
      <div class="ambulance">
        <iframe src="https://lottie.host/embed/ade1aa99-54df-4e42-a554-c441733afef9/xElsAGpNsb.lottie"></iframe>
      </div>
    </section>
  </main>

  <!-- Why Choose Us -->
  <section class="container position-relative py-5 overflow-visible" style="background-color:#fff;">
    <h2 class="text-center mb-5" style="color:#000; font-weight:bold;" data-aos="fade-up">Why Choose Us?</h2>

    <img src="images/c-line-graphic.b61cdc284ef13f1c.svg" alt="" class="float-y" style="margin-left:-350px; height:260px;">

    <div class="features-container">
      <div class="feature-box" data-aos="fade-up" data-aos-delay="0">
        <i class="fas fa-heart-pulse"></i>
        <p>Patient First Policy</p>
      </div>
      <div class="feature-box" data-aos="fade-up" data-aos-delay="100">
        <i class="fas fa-stopwatch-20"></i>
        <p>Emergency Response in 15 Minutes or Less</p>
      </div>
      <div class="feature-box" data-aos="fade-up" data-aos-delay="200">
        <i class="fas fa-headset"></i>
        <p>24/7 Support</p>
      </div>
      <div class="feature-box" data-aos="fade-up" data-aos-delay="300">
        <i class="fas fa-truck-medical"></i>
        <p>Largest Fleet of Ambulances Nationwide</p>
      </div>
    </div>

    <div class="mx-auto position-relative" style="max-width:720px; height:280px; margin-top:200px;">
      <img alt="Interior" class="img-top-left" src="images/f-kit.jpg" data-aos="fade-right"/>
      <img alt="Ambulances" class="img-bottom-right" src="images/ambulances.jpg" data-aos="fade-left" data-aos-delay="100"/>
      <div>
        <img src="images/zig-zag-line-b.4edbbeac9af90915.svg" alt="" class="float-y" style="height:120px; margin-left:-280px; margin-top:-280px; position:absolute; z-index:1;">
      </div>
     

      <button class="btn-book">BOOK NOW</button>
      <div>
        <img src="images/plus-bg2.eed122fb80deea78.svg" alt="" class="float-y" style="height:300px; margin-top:-390px; margin-left:730px;">
      </div>
    </div>
  </section>

  <!-- App Features Section -->
  <div class="app-features-section">
    <section class="container py-5">
      <div class="row g-5 align-items-start">
        
        <!-- Left Side (2 Cards + Remaining Features) -->
        <div class="col-md-8">
          
          <!-- First Row: 2 Cards -->
          <div class="row g-4 mb-4">
            <div class="d-flex justify-content-between flex-nowrap w-100" style="margin-left: -40px; flex: 0 0 40%;">
              <div class="feature-card animate-card">
                <div class="feature-content">
                  <h3 class="feature-title">On the go convenience</h3>
                  <p class="feature-text">One touch access to medical emergency services.</p>
                </div>
                <div class="feature-icon-wrapper">
                  <i class="icon1 fas fa-mobile-alt"></i>
                </div>
              </div>
            </div>
            <div class="d-flex justify-content-between flex-nowrap w-100" style="flex: 0 0 40%;">
              <div class="feature-card animate-card">
                <div class="feature-content">
                  <h3 class="feature-title">Advance <br>Booking</h3>
                  <p class="feature-text">Book ambulances in advance for hassle-free hospital visits.</p>
                </div>
                <div class="feature-icon-wrapper" >
                  <i class="icon2 fas fa-calendar-check"></i>
                </div>
              </div>
            </div>
          </div>

          <!-- Second Row: Remaining Cards -->
          <div class="d-flex justify-content-between flex-nowrap w-100">

            <!-- Transparent Pricing -->
            <div class="feature-card animate-card " style="flex: 0 0 38%; margin-left: -40px; height: 240px;">
              <div class="feature-content">
                <h3 class="feature-title">Transparent <br>Pricing</h3>
                <p class="feature-text">Convenient mechanism, with online and cash payment mode.</p>
              </div>
              <div class="feature-icon-wrapper">
                <i class="icon3 fas fa-dollar-sign"></i>
              </div>
            </div>

            <!-- Emergency Contact -->
            <div class="feature-card animate-card " style="flex: 0 0 38%; margin-left: 26px; height: 240px;">
              <div class="feature-content">
                <h3 class="feature-title">Emergency <br>Contact</h3>
                <p class="feature-text">Keep your dear ones close with emergency contact option.</p>
              </div>
              <div class="feature-icon-wrapper">
                <i class="icon4 fas fa-phone-alt"></i>
              </div>
            </div>

            <!-- Tips & Advice -->
            <div class="feature-card animate-card " style="flex: 0 0 38%; margin-left: 26px; height: 240px;">
              <div class="feature-content">
                <h3 class="feature-title">Tips & Advice; <br>First Aid <br>Information
    </h3>
                <p class="feature-text">Arm yourself with relevant information during any emergency scenario.</p>
              </div>
              <div class="feature-icon-wrapper">
                <i class="icon5 fas fa-book-medical"></i>
              </div>
            </div>

            <!-- Easy to Talk -->
            <div class="feature-card animate-card " style="flex: 0 0 38%; margin-left: 26px; height: auto;">
              <div class="feature-content">
                <h3 class="feature-title">Easy to Talk</h3>
                <p class="feature-text">Seamless communication with ambulance drivers.</p>
              </div>
              <div class="feature-icon-wrapper">
                <i class="icon6 fas fa-comments"></i>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Right Side: App Info -->
        <div class="col-md-4 d-flex flex-column justify-content-start ps-md-4" style="margin-left: -140px; margin-top: 60px;">
          <h2 class="app-features-title animate-card">App Features</h2>
          <p class="app-features-text animate-card">
            Book ambulances in emergency or in advance.<br/>
            Experience our seamless platform.
          </p>
          <img src="images/c-line-graphic.b61cdc284ef13f1c.svg" alt="" style="height: 250px; width: 150px; margin-top: -200px; margin-left: 400px;">
        </div>
      </div>
    </section>
  </div>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script>
    AOS.init({
      duration: 900,
      easing: 'ease-out-cubic',
      once: true,       // animate once per element
      offset: 80        // trigger a bit before in viewport
    });

    // Reveal on scroll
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
  </script>
</body>
</html>