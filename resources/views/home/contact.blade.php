<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>Contact Us - MeduLance</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet"/>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
  <link rel="stylesheet" href="https://unpkg.com/aos@2.3.4/dist/aos.css"/>

  <style>
    body { 
      font-family: 'Inter', sans-serif; 
      background-color: #fff;
    }
    
    /* Header and Navigation */
    header {
      background: #fff;
      box-shadow: 0 2px 15px rgba(0,0,0,0.08);
    }
    
    .logo-text { 
      color: #00bfff; 
      font-weight:600; 
      font-size:28px; 
      user-select:none; 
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
    
    /* Contact Section */
    .contact-hero {
      background: linear-gradient(to right, #CDEEFA, #FFFFFF);
      padding: 80px 0;
      position: relative;
      overflow: hidden;
    }
    
    .contact-title {
      font-weight: 700;
      font-size: 42px;
      color: #000;
      margin-bottom: 20px;
    }
    
    .contact-subtitle {
      color: #00bfff;
      font-weight: 600;
      font-size: 28px;
      margin-bottom: 30px;
    }
    
    .contact-card {
      background: #fff;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      padding: 40px;
      margin-top: 30px;
    }
    
    .contact-info-box {
      background: #f8f9fa;
      border-radius: 12px;
      padding: 25px;
      margin-bottom: 25px;
      transition: all 0.3s ease;
    }
    
    .contact-info-box:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    
    .contact-icon {
      font-size: 28px;
      color: #f91c57;
      margin-bottom: 15px;
    }
    
    .contact-form .form-control {
      height: 55px;
      border-radius: 9px;
      border: 2px solid #e9ecef;
      padding-left: 20px;
      font-size: 17px;
      transition: all 0.3s ease;
    }
    
    .contact-form .form-control:focus {
      border-color: #00bfff;
      box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
    }
    
    .contact-form textarea.form-control {
      height: auto;
      padding-top: 15px;
    }
    
    .map-container {
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 10px 30px rgba(0,0,0,0.1);
      height: 400px;
    }
    
    /* Footer */
    .footer {
      background: linear-gradient(to right, #0d6efd, #00bfff);
      color: white;
      padding: 40px 0 20px;
    }
    
    .footer-title {
      font-weight: 700;
      font-size: 24px;
      margin-bottom: 20px;
    }
    
    .footer-links a {
      color: rgba(255,255,255,0.8);
      text-decoration: none;
      display: block;
      margin-bottom: 10px;
      transition: all 0.3s ease;
    }
    
    .footer-links a:hover {
      color: white;
      transform: translateX(5px);
    }
    
    .social-icons a {
      display: inline-block;
      width: 40px;
      height: 40px;
      background: rgba(255,255,255,0.1);
      border-radius: 50%;
      text-align: center;
      line-height: 40px;
      color: white;
      margin-right: 10px;
      transition: all 0.3s ease;
    }
    
    .social-icons a:hover {
      background: #f91c57;
      transform: translateY(-5px);
    }
    
    /* Responsive */
    @media (max-width: 768px) {
      .contact-title {
        font-size: 32px;
      }
      
      .contact-subtitle {
        font-size: 22px;
      }
      
      .contact-card {
        padding: 25px;
      }
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="container d-flex align-items-center justify-content-between py-3" data-aos="fade-down">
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
        <li><a href="{{ route('contact') }}">Contact us </a></li>

        @auth
          @if(Auth::user()->role === 'admin')
            <li><a href="{{ route('admin.dashboard') }}">Admin Dashboard</a></li>
            <li><a href="{{ route('admin.emergency.index') }}">Manage Requests</a></li>
            <li><a href="{{ route('admin.drivers.index') }}">Drivers</a></li>
          @elseif(Auth::user()->role === 'driver')
            <li><a href="{{ route('driver.dashboard') }}">Driver Dashboard</a></li>
            <li><a href="{{ route('driver.requests') }}">My Assigned Requests</a></li>
          @else
            <li><a href="{{ route('home') }}">Home</a></li>
            <li><a href="{{ route('emergency.request') }}">Emergency Request</a></li>
            <li><a href="{{ route('user.medical-info') }}">Medical Info</a></li>
          @endif
          <!-- Logout Button -->
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="btn btn-outline-pink" style="margin-left:10px;">
                Logout
              </button>
            </form>
          </li>
        @else
          <li>
            <a href="{{ route('login') }}" class="btn btn-outline-pink">LOGIN</a>
          </li>
          <li>
            <button class="btn btn-pink mx-4">BOOK NOW</button>
          </li>
        @endauth
      </ul>
    </nav>
  </header>

  <!-- Contact Hero Section -->
  <section class="contact-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-6" data-aos="fade-right">
          <h1 class="contact-title">Get in Touch With Us</h1>
          <h2 class="contact-subtitle">We're Here to Help 24/7</h2>
          <p class="lead" style="color: #707070; font-size: 18px;">
            Have questions about our emergency ambulance services? Need to schedule a non-emergency transport? 
            Reach out to our team and we'll respond as quickly as we respond to emergencies.
          </p>
        </div>
        <div class="col-lg-6" data-aos="fade-left" data-aos-delay="200">
          <img src="images/contact-ambulance.svg" alt="Contact MeduLance" class="img-fluid">
        </div>
      </div>
    </div>
  </section>

  <!-- Contact Content -->
  <section class="container py-5">
    <div class="row">
      <!-- Contact Information -->
      <div class="col-lg-4 mb-5" data-aos="fade-up">
        <div class="contact-info-box">
          <div class="contact-icon">
            <i class="fas fa-phone-alt"></i>
          </div>
          <h3>Emergency Hotline</h3>
          <p style="font-size: 20px; color: #f91c57; font-weight: 600;">+91 88829 78888</p>
          <p>Available 24/7 for emergency assistance</p>
        </div>
        
        <div class="contact-info-box">
          <div class="contact-icon">
            <i class="fas fa-envelope"></i>
          </div>
          <h3>Email Us</h3>
          <p>support@medulance.com</p>
          <p>info@medulance.com</p>
        </div>
        
        <div class="contact-info-box">
          <div class="contact-icon">
            <i class="fas fa-map-marker-alt"></i>
          </div>
          <h3>Visit Our Office</h3>
          <p>123 Healthcare Avenue, Medical District</p>
          <p>New Delhi, 110001</p>
        </div>
        
        <div class="contact-info-box">
          <div class="contact-icon">
            <i class="fas fa-clock"></i>
          </div>
          <h3>Office Hours</h3>
          <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
          <p>Saturday: 10:00 AM - 4:00 PM</p>
          <p>Emergency services available 24/7</p>
        </div>
      </div>
      
      <!-- Contact Form -->
      <div class="col-lg-8" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-card">
          <h2 class="mb-4" style="color: #00bfff;">Send us a Message</h2>
          <form class="contact-form">
            <div class="row">
              <div class="col-md-6 mb-3">
                <input type="text" class="form-control" placeholder="Your Name">
              </div>
              <div class="col-md-6 mb-3">
                <input type="email" class="form-control" placeholder="Your Email">
              </div>
            </div>
            <div class="mb-3">
              <input type="text" class="form-control" placeholder="Subject">
            </div>
            <div class="mb-3">
              <textarea class="form-control" rows="5" placeholder="Your Message"></textarea>
            </div>
            <button type="submit" class="btn btn-pink w-100">Send Message</button>
          </form>
        </div>
      </div>
    </div>
    
    <!-- Map Section -->
    <div class="row mt-5">
      <div class="col-12" data-aos="fade-up">
        <div class="map-container">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14008.107842557303!2d77.206532!3d28.613895!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390ce2fdfb115d3b%3A0x6a1e2b3d3e3e3e3e!2sNew%20Delhi%2C%20Delhi!5e0!3m2!1sen!2sin!4v1633600000000!5m2!1sen!2sin" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy">
          </iframe>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="row">
        <div class="col-lg-4 mb-4">
          <h3 class="footer-title">MeduLance</h3>
          <p>24/7 emergency ambulance services at your fingertips. Fast response, professional care, and peace of mind when you need it most.</p>
          <div class="social-icons mt-4">
            <a href="#"><i class="fab fa-facebook-f"></i></a>
            <a href="#"><i class="fab fa-twitter"></i></a>
            <a href="#"><i class="fab fa-instagram"></i></a>
            <a href="#"><i class="fab fa-linkedin-in"></i></a>
          </div>
        </div>
        
        <div class="col-lg-3 col-md-4 mb-4">
          <h4 class="footer-title">Contact Info</h4>
          <div class="footer-links">
            <a href="tel:+918882978888"><i class="fas fa-phone me-2"></i> +91 88829 78888</a>
            <a href="mailto:support@medulance.com"><i class="fas fa-envelope me-2"></i> support@medulance.com</a>
            <a href="#"><i class="fas fa-map-marker-alt me-2"></i> New Delhi, India</a>
          </div>
        </div>
      </div>
      <div class="text-center pt-4 border-top border-light">
        <p>&copy; 2023 MeduLance. All rights reserved.</p>
      </div>
    </div>
  </footer>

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
  </script>
</body>
</html>