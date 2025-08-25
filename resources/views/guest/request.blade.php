@extends('layouts.app')
@section('title', 'Emergency Request')

@section('content')
<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-danger text-white">
            <h3><i class="fas fa-ambulance me-2"></i> Emergency Request</h3>
        </div>
        <div class="card-body">
           <form action="{{ route('guest.request.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Phone</label>
        <input type="text" name="phone" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Pickup Address</label>
        <input type="text" name="pickup_address" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Hospital Name</label>
        <input type="text" name="hospital_name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Request Type</label>
        <select name="type" class="form-control" required>
            <option value="emergency">Emergency</option>
            <option value="non_emergency">Non-Emergency</option>
        </select>
    </div>
    <div class="mb-3">
        <label>Critical Medical Info</label>
        <textarea name="critical_info" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-danger w-100">Submit Request</button>
</form>

        </div>
    </div>
</div>
@endsection
