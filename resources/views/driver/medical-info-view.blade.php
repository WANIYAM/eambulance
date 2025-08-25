@extends('driver.layout')

@section('content')
<div class="container">
    <h2>Medical Profile: {{ $user->name }}</h2>

    @if(!$profile)
        <div class="alert alert-warning">No medical information available for this patient.</div>
    @else
        <div class="card mb-3">
            <div class="card-header bg-info text-white">
                Basic Information
            </div>
            <div class="card-body">
                <p><strong>Name:</strong> {{ $user->name }}</p>
                <p><strong>Email:</strong> {{ $user->email ?? 'N/A' }}</p>
                <p><strong>Phone:</strong> {{ $user->phone ?? 'N/A' }}</p>
                <p><strong>Age:</strong> {{ $profile->age ?? 'N/A' }}</p>
                <p><strong>Gender:</strong> {{ ucfirst($profile->gender) ?? 'N/A' }}</p>
            </div>
        </div>

        <div class="card mb-3">
            <div class="card-header bg-primary text-white">
                Medical Details
            </div>
            <div class="card-body">
                <p><strong>Blood Group:</strong> {{ $profile->blood_group ?? 'N/A' }}</p>
                <p><strong>Allergies:</strong> {{ $profile->allergies ?? 'None' }}</p>
                <p><strong>Chronic Conditions:</strong> {{ $profile->chronic_conditions ?? 'None' }}</p>
                <p><strong>Medications:</strong> {{ $profile->medications ?? 'None' }}</p>
                <p><strong>Emergency Contact:</strong> {{ $profile->emergency_contact ?? 'N/A' }}</p>
            </div>
        </div>

        <a href="{{ route('driver.medical-info.list') }}" class="btn btn-secondary">Back to List</a>
    @endif
</div>
@endsection
