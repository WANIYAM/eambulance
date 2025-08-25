@extends('layouts.app')

@section('content')
<div class="container">
    <h2>{{ $medicalProfile ? 'Edit' : 'Add' }} Medical Information</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('user.medical-info.update') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="blood_group" class="form-label">Blood Group</label>
            <input type="text" name="blood_group" id="blood_group" class="form-control" 
                value="{{ old('blood_group', $medicalProfile->blood_group ?? '') }}">
        </div>

        <div class="mb-3">
            <label for="allergies" class="form-label">Allergies</label>
            <textarea name="allergies" id="allergies" class="form-control">{{ old('allergies', $medicalProfile->allergies ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="chronic_conditions" class="form-label">Chronic Conditions</label>
            <textarea name="chronic_conditions" id="chronic_conditions" class="form-control">{{ old('chronic_conditions', $medicalProfile->chronic_conditions ?? '') }}</textarea>
        </div>

        <div class="mb-3">
            <label for="medications" class="form-label">Medications</label>
            <textarea name="medications" id="medications" class="form-control">{{ old('medications', $medicalProfile->medications ?? '') }}</textarea>
        </div>

        <button type="submit" class="btn btn-success">{{ $medicalProfile ? 'Update' : 'Save' }}</button>
        <a href="#" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
