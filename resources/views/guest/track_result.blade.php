@extends('layouts.app')
@section('title', 'Request Status')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-success text-white">
            <h4><i class="fas fa-ambulance me-2"></i> Request Status</h4>
        </div>
        <div class="card-body">
            <ul class="list-group">
                <li class="list-group-item"><strong>ID:</strong> {{ $requestData->id }}</li>
                <li class="list-group-item"><strong>Name:</strong> {{ $requestData->name }}</li>
                <li class="list-group-item"><strong>Phone:</strong> {{ $requestData->phone }}</li>
                <li class="list-group-item"><strong>Pickup Address:</strong> {{ $requestData->pickup_address }}</li>
                <li class="list-group-item"><strong>Hospital:</strong> {{ $requestData->hospital_name }}</li>
                <li class="list-group-item"><strong>Type:</strong> {{ ucfirst($requestData->type) }}</li>
                <li class="list-group-item">
                    <strong>Status:</strong> 
                    <span class="badge 
                        @if($requestData->status == 'pending') bg-warning text-dark 
                        @elseif($requestData->status == 'assigned') bg-info 
                        @elseif($requestData->status == 'in_progress') bg-primary 
                        @elseif($requestData->status == 'completed') bg-success 
                        @elseif($requestData->status == 'cancelled') bg-danger 
                        @endif">
                        {{ ucfirst($requestData->status) }}
                    </span>
                </li>
                <li class="list-group-item"><strong>Created At:</strong> {{ $requestData->created_at->format('d M Y, h:i A') }}</li>
            </ul>

            <div class="mt-4 text-center">
                <a href="{{ route('guest.track') }}" class="btn btn-outline-secondary">Track Another Request</a>
                <a href="{{ route('register', ['request_id' => $requestData->id]) }}" class="btn btn-success">
                    Create Account to Save History
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
