@extends('layouts.app')


@section('title', 'MeduLance Login')

@section('content')
<div class="container">
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="login-container animate__animated animate__fadeIn">
    <div class="login-card">
      <div class="login-header">
        <div class="login-icon">
          <i class="fas fa-ambulance"></i>
        </div>
        <h2 class="login-title">MeduLance Login</h2>
        <p class="login-subtitle">Access your emergency medical services account</p>
      </div>
      
      <div class="login-body">
        <form method="POST" action="{{ route('login') }}">
          @csrf
          
          <!-- Email Input -->
          <div class="input-group">
            <span class="input-icon">
              <i class="fas fa-envelope"></i>
            </span>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required autofocus placeholder="Enter your email">
          </div>
          @error('email')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          
          <!-- Password Input -->
          <div class="input-group">
            <span class="input-icon">
              <i class="fas fa-lock"></i>
            </span>
            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                   name="password" required placeholder="Enter your password">
          </div>
          @error('password')
            <span class="invalid-feedback" role="alert">
              <strong>{{ $message }}</strong>
            </span>
          @enderror
          
          <!-- Remember Me -->
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="remember" id="remember">
            <label class="form-check-label" for="remember">Remember Me</label>
          </div>
          
          <!-- Login Button -->
          <button type="submit" class="login-btn">
            <i class="fas fa-sign-in-alt"></i> Login
          </button>
          
          <!-- Additional Options -->
          <div class="login-options">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="showPassword">
              <label class="form-check-label" for="showPassword">Show Password</label>
            </div>
            
            @if (Route::has('password.request'))
              <a class="forgot-password" href="{{ route('password.request') }}">
                Forgot Password?
              </a>
            @endif
          </div>
        </form>
      </div>
      
      <div class="login-footer">
        <p>Don't have an account? <a href="{{ route('register') }}">Sign Up</a></p>
      </div>
    </div>
  </div>
</div>
</div>
<style>
  body { 
    font-family: 'Inter', sans-serif; 
    /* background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); */
    min-height: 100vh;
    /* display: flex; */
    /* align-items: center; */
    padding: 20px;
  }
  
  .login-container {
    max-width: 450px;
    width: 100%;
    margin: 0 auto;
  }
  
  .login-card {
    border: none;
    border-radius: 20px;
    box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    background: white;
  }
  
  .login-header {
    background: linear-gradient(135deg, #00bfff 0%, #f91c57 100%);
    color: white;
    text-align: center;
    padding: 30px 20px;
  }
  
  .login-icon {
    font-size: 50px;
    margin-bottom: 15px;
    display: inline-block;
    background: rgba(255, 255, 255, 0.2);
    width: 80px;
    height: 80px;
    line-height: 80px;
    border-radius: 50%;
    animation: pulse 2s infinite;
  }
  
  @keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
  }
  
  .login-title {
    font-weight: 700;
    font-size: 28px;
    margin-bottom: 5px;
  }
  
  .login-subtitle {
    font-size: 16px;
    opacity: 0.9;
  }
  
  .login-body {
    padding: 30px;
  }
  
  .form-label {
    font-weight: 600;
    color: #333;
    margin-bottom: 8px;
  }
  
  .input-group {
    position: relative;
    margin-bottom: 20px;
  }
  
  .form-control {
    border: 2px solid #e9ecef;
    border-radius: 10px;
    padding: 15px 15px 15px 45px;
    font-size: 16px;
    transition: all 0.3s ease;
    height: 55px;
  }
  
  .form-control:focus {
    border-color: #00bfff;
    box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
  }
  
  .input-icon {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #00bfff;
    font-size: 18px;
    z-index: 5;
  }
  
  .form-check {
    margin-bottom: 20px;
  }
  
  .form-check-input {
    width: 18px;
    height: 18px;
    margin-top: 0.25rem;
    border: 2px solid #dee2e6;
  }
  
  .form-check-input:checked {
    background-color: #f91c57;
    border-color: #f91c57;
  }
  
  .form-check-input:focus {
    border-color: #00bfff;
    box-shadow: 0 0 0 0.2rem rgba(0, 191, 255, 0.25);
  }
  
  .form-check-label {
    color: #555;
    margin-left: 5px;
  }
  
  .login-btn {
    background: linear-gradient(135deg, #f91c57 0%, #e1154a 100%);
    color: white;
    border: none;
    border-radius: 10px;
    padding: 15px;
    font-size: 18px;
    font-weight: 700;
    width: 100%;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
  }
  
  .login-btn:hover {
    background: linear-gradient(135deg, #e1154a 0%, #c9103f 100%);
    transform: translateY(-2px);
  }
  
  .login-btn:active {
    transform: translateY(0);
  }
  
  .login-footer {
    text-align: center;
    padding: 20px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
  }
  
  .login-footer a {
    color: #00bfff;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s ease;
  }
  
  .login-footer a:hover {
    color: #f91c57;
    text-decoration: underline;
  }
  
  .invalid-feedback {
    display: block;
    margin-top: 5px;
    color: #f91c57;
    font-size: 14px;
  }
  
  .is-invalid {
    border-color: #f91c57 !important;
  }
  
  .is-invalid:focus {
    box-shadow: 0 0 0 0.2rem rgba(249, 28, 87, 0.25) !important;
  }
  
  .login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-top: 15px;
    font-size: 14px;
  }
  
  .forgot-password {
    color: #00bfff;
    text-decoration: none;
    transition: all 0.3s ease;
  }
  
  .forgot-password:hover {
    color: #f91c57;
    text-decoration: underline;
  }
  
  @media (max-width: 576px) {
    .login-body {
      padding: 20px;
    }
    
    .login-header {
      padding: 25px 15px;
    }
    
    .login-title {
      font-size: 24px;
    }
  }
</style>

<script>
  // Toggle password visibility
  document.getElementById('showPassword').addEventListener('change', function() {
    const passwordInput = document.getElementById('password');
    if (this.checked) {
      passwordInput.type = 'text';
    } else {
      passwordInput.type = 'password';
    }
  });
</script>
@endsection