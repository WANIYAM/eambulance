@extends('layouts.app')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
  <div class="col-md-6">
    <div class="card shadow-lg border-0 rounded-4">
      <div class="card-header text-center bg-danger text-white">
        <h4><i class="fas fa-user-plus"></i> eAmbulance Sign Up</h4>
      </div>
      <div class="card-body p-4">
        <form method="POST" action="{{ route('register') }}">
          @csrf

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="name" class="form-label">Full Name</label>
              <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                     name="name" value="{{ old('name') }}" required>
              @error('name')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>

            <div class="col-md-6 mb-3">
              <label for="phone" class="form-label">Phone</label>
              <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                     name="phone" value="{{ old('phone') }}" required>
              @error('phone')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>
          </div>

          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                   name="email" value="{{ old('email') }}" required>
            @error('email')
              <span class="invalid-feedback">{{ $message }}</span>
            @enderror
          </div>
<div class="row">
  <div class="col-md-6 mb-3">
    <label for="role" class="form-label">Role</label>
    <select id="role" name="role" class="form-select @error('role') is-invalid @enderror" required>
      <option value="">-- Select Role --</option>
      <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>User</option>
      <option value="driver" {{ old('role') == 'driver' ? 'selected' : '' }}>Driver</option>
      <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
    </select>
    @error('role')
      <span class="invalid-feedback">{{ $message }}</span>
    @enderror
  </div>
</div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="password" class="form-label">Password</label>
              <input id="password" type="password" class="form-control @error('password') is-invalid @enderror"
                     name="password" required>
              @error('password')
                <span class="invalid-feedback">{{ $message }}</span>
              @enderror
            </div>
            <div class="col-md-6 mb-3">
              <label for="password-confirm" class="form-label">Confirm Password</label>
              <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
            </div>
          </div>

          <button type="submit" class="btn btn-danger w-100">Sign Up</button>
        </form>
      </div>
      <div class="card-footer text-center">
        <a href="{{ route('login') }}">Already have an account? Login</a>
      </div>
    </div>
  </div>
</div>
@endsection
