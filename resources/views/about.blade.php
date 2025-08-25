@extends('layouts.app')

@section('title', 'About MeduLance')

@section('content')
<div class="about-header" data-aos="fade-down">
  <h1 class="about-title">About MeduLance</h1>
  <p class="about-subtitle">Revolutionizing emergency medical response with technology and compassion</p>
</div>

<div class="container">
  <div class="row">
    <div class="col-lg-10 mx-auto">
      <!-- Mission Card -->
      <div class="feature-card" data-aos="fade-right">
        <h3 class="feature-title">Our Mission</h3>
        <p class="feature-text">
          To provide timely, efficient, and reliable emergency medical transportation services 
          to those in need, ensuring that help arrives when it matters most. We are committed 
          to saving lives through innovation, dedication, and the highest standards of patient care.
        </p>
      </div>
      
      <!-- Story Card -->
      <div class="feature-card" data-aos="fade-left">
        <h3 class="feature-title">Our Story</h3>
        <p class="feature-text">
          Founded in 2020, MeduLance was created to address the critical need for faster 
          emergency response times. Our team of medical professionals and technologists 
          came together to develop a system that connects those in need with the nearest 
          available ambulance. What started as a simple idea has now grown into a 
          comprehensive emergency medical service provider operating across multiple cities.
        </p>
      </div>
      
      <!-- Vision Card -->
      <div class="feature-card" data-aos="fade-right">
        <h3 class="feature-title">Our Vision</h3>
        <p class="feature-text">
          To create a world where emergency medical help is always within reach, regardless 
          of location or circumstances. We envision a future where technology and healthcare 
          seamlessly integrate to provide instant access to life-saving services, reducing 
          response times and ultimately saving more lives every day.
        </p>
      </div>
    </div>
  </div>
  
  <!-- Stats Section -->
  <div class="stats-section" data-aos="zoom-in">
    <div class="row">
      <div class="col-md-3 col-6">
        <div class="stat-item">
          <div class="stat-number">5000+</div>
          <div class="stat-label">Emergencies Served</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-item">
          <div class="stat-number">150+</div>
          <div class="stat-label">Ambulances</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-item">
          <div class="stat-number">24/7</div>
          <div class="stat-label">Availability</div>
        </div>
      </div>
      <div class="col-md-3 col-6">
        <div class="stat-item">
          <div class="stat-number">15 min</div>
          <div class="stat-label">Avg. Response Time</div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Values Section -->
  <div class="values-section">
    <h2 class="section-title" data-aos="fade-up">Our Values</h2>
    <div class="row">
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
        <div class="value-item">
          <div class="value-icon">
            <i class="fas fa-heart"></i>
          </div>
          <h3 class="value-title">Compassion</h3>
          <p class="value-desc">We treat every patient with empathy, dignity, and respect during their most vulnerable moments.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
        <div class="value-item">
          <div class="value-icon">
            <i class="fas fa-bolt"></i>
          </div>
          <h3 class="value-title">Speed</h3>
          <p class="value-desc">We prioritize rapid response times because every second counts in emergency situations.</p>
        </div>
      </div>
      <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
        <div class="value-item">
          <div class="value-icon">
            <i class="fas fa-shield-alt"></i>
          </div>
          <h3 class="value-title">Reliability</h3>
          <p class="value-desc">We maintain the highest standards of service quality and dependability when you need us most.</p>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Contact CTA -->
  <div class="contact-cta" data-aos="zoom-in">
    <h2 class="mb-4">Ready to learn more about our services?</h2>
    <button class="btn btn-pink">Contact Us</button>
  </div>
</div>

<style>
  .about-header {
    text-align: center;
    padding: 60px 0 40px;
    background: linear-gradient(to right, #CDEEFA, #FFFFFF);
    border-radius: 15px;
    margin-bottom: 40px;
  }
  
  .about-title {
    font-weight: 700;
    font-size: 48px;
    color: #00bfff;
    margin-bottom: 20px;
  }
  
  .about-subtitle {
    color: #707070;
    font-size: 20px;
    max-width: 700px;
    margin: 0 auto;
  }
  
  .feature-card {
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    padding: 30px;
    margin-bottom: 30px;
    transition: all 0.3s ease;
    border: none;
    position: relative;
    overflow: hidden;
  }
  
  .feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 5px;
    height: 100%;
    background: linear-gradient(to bottom, #00bfff, #f91c57);
  }
  
  .feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.15);
  }
  
  .feature-title {
    font-weight: 700;
    font-size: 28px;
    color: #000;
    margin-bottom: 20px;
    position: relative;
    padding-bottom: 15px;
  }
  
  .feature-title::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 60px;
    height: 4px;
    background: #f91c57;
    border-radius: 2px;
  }
  
  .feature-text {
    color: #555;
    font-size: 18px;
    line-height: 1.7;
  }
  
  .stats-section {
    background: linear-gradient(135deg, #00bfff 0%, #f91c57 100%);
    padding: 60px 0;
    border-radius: 15px;
    margin: 50px 0;
    color: white;
  }
  
  .stat-item {
    text-align: center;
    padding: 20px;
  }
  
  .stat-number {
    font-size: 48px;
    font-weight: 700;
    margin-bottom: 10px;
  }
  
  .stat-label {
    font-size: 18px;
    opacity: 0.9;
  }
  
  .values-section {
    padding: 50px 0;
  }
  
  .section-title {
    font-weight: 700;
    font-size: 36px;
    color: #00bfff;
    margin-bottom: 40px;
    text-align: center;
  }
  
  .value-item {
    text-align: center;
    padding: 30px 20px;
    background: #fff;
    border-radius: 15px;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: all 0.3s ease;
    margin-bottom: 30px;
    border: none;
  }
  
  .value-item:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.15);
  }
  
  .value-icon {
    font-size: 50px;
    color: #f91c57;
    margin-bottom: 20px;
  }
  
  .value-title {
    font-weight: 700;
    font-size: 22px;
    color: #000;
    margin-bottom: 15px;
  }
  
  .value-desc {
    color: #555;
    font-size: 16px;
  }
  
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
    border: none;
  }
  
  .btn-pink:hover { 
    background-color: #e1154a !important; 
    transform: translateY(-2px);
  }
  
  .contact-cta {
    text-align: center;
    padding: 50px 0;
  }
  
  @media (max-width: 768px) {
    .about-title {
      font-size: 36px;
    }
    
    .about-subtitle {
      font-size: 18px;
    }
    
    .feature-title {
      font-size: 24px;
    }
    
    .feature-text {
      font-size: 16px;
    }
    
    .stat-number {
      font-size: 36px;
    }
  }
</style>
@endsection