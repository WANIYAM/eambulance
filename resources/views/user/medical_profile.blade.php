@extends('layouts.app')

@section('content')
<div class="container">
    <h2>My Medical Profile</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form method="POST" action="{{ route('user.medical.profile.store') }}">
        @csrf

        <div class="mb-3">
            <label>Blood Group</label>
            <input type="text" name="blood_group" class="form-control" value="{{ $profile->blood_group ?? '' }}">
        </div>

        <div class="mb-3">
            <label>Allergies</label>
            <textarea name="allergies" class="form-control">{{ $profile->allergies ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Chronic Conditions</label>
            <textarea name="chronic_conditions" class="form-control">{{ $profile->chronic_conditions ?? '' }}</textarea>
        </div>

        <div class="mb-3">
            <label>Medications</label>
            <textarea name="medications" class="form-control">{{ $profile->medications ?? '' }}</textarea>
        </div>

        <button class="btn btn-primary">Save Profile</button>
    </form>
</div>
@endsection
