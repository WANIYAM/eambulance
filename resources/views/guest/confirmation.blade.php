@extends('layouts.app')
@section('title', 'Request Submitted')

@section('content')
<div class="container mt-5">
    <div class="alert alert-success shadow-lg">
        <h4>✅ Request Submitted Successfully!</h4>
        <p>Request ID: <strong>{{ $request->id }}</strong></p>
        <p>Status: <span class="badge bg-warning text-dark">{{ $request->status }}</span></p>
        <p>Timestamp: {{ $request->created_at->format('d M Y, h:i A') }}</p>
    </div>

    <!-- Popup Trigger -->
    <button class="btn btn-primary mt-3" data-bs-toggle="modal" data-bs-target="#createAccountModal">
        Create an Account to Save Your History
    </button>
</div>

<!-- Bootstrap Modal -->
<div class="modal fade" id="createAccountModal" tabindex="-1" aria-labelledby="createAccountModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="createAccountModalLabel">Save Your History</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>If you create an account, this emergency request will be linked to your profile so you can view your request history anytime.</p>
        <a href="{{ route('register') }}?request_id={{ $request->id }}" class="btn btn-success w-100">Create Account</a>
      </div>
    </div>
  </div>
</div>
@endsection
