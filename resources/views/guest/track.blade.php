@extends('layouts.app')
@section('title', 'Track My Request')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white">
            <h4><i class="fas fa-search me-2"></i> Track My Emergency Request</h4>
        </div>
        <div class="card-body">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            <form action="{{ route('guest.track.find') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="id">Request ID</label>
                    <input type="number" name="id" id="id" class="form-control" placeholder="Enter your Request ID" required>
                </div>
                <div class="mb-3">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" placeholder="Enter your Phone" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Track Request</button>
            </form>
        </div>
    </div>
</div>
@endsection
