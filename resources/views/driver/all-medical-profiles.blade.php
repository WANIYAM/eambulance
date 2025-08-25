@extends('driver.layout')

@section('content')
<div class="container">
    <h2>All Medical Profiles of My Assigned Requests</h2>

    @forelse($requests as $req)
        <div class="card mb-3">
            <div class="card-header">
                {{ $req->user->name ?? 'Guest' }}
            </div>
            <div class="card-body">
                <p><strong>Blood Group:</strong> {{ $req->user->medicalProfile->blood_group ?? 'N/A' }}</p>
                <p><strong>Allergies:</strong> {{ $req->user->medicalProfile->allergies ?? 'N/A' }}</p>
                <p><strong>Chronic Conditions:</strong> {{ $req->user->medicalProfile->chronic_conditions ?? 'N/A' }}</p>
                <p><strong>Medications:</strong> {{ $req->user->medicalProfile->medications ?? 'N/A' }}</p>
            </div>
        </div>
    @empty
        <p>No medical profiles found for your assigned requests.</p>
    @endforelse
</div>
@endsection
