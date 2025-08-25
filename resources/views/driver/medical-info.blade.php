@extends('driver.layout')

@section('content')
<div class="container">
    <h2>Medical Info for {{ $request->user->name ?? 'Guest' }}</h2>

    <table class="table table-striped">
        <tr>
            <th>Blood Group</th>
            <td>{{ $request->user->medicalProfile->blood_group ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Allergies</th>
            <td>{{ $request->user->medicalProfile->allergies ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Chronic Conditions</th>
            <td>{{ $request->user->medicalProfile->chronic_conditions ?? 'N/A' }}</td>
        </tr>
        <tr>
            <th>Medications</th>
            <td>{{ $request->user->medicalProfile->medications ?? 'N/A' }}</td>
        </tr>
    </table>

    <a href="{{ route('driver.requests') }}" class="btn btn-secondary">Back to Requests</a>
</div>
@endsection
