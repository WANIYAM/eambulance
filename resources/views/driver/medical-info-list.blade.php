@extends('driver.layout')

@section('content')
<div class="container">
    <h2>Patient Medical Information</h2>
    @if(session('success')) 
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error')) 
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Patient Name</th>
                <th>Phone</th>
                <th>Request Type</th>
                <th>Status</th>
                <th>Medical Info</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
                <tr>
                    <td>{{ $req->user->name ?? $req->name ?? 'Guest' }}</td>
                    <td>{{ $req->user->phone ?? $req->phone }}</td>
                    <td>{{ ucfirst($req->type) }}</td>
                    <td>{{ ucfirst(str_replace('_',' ',$req->status)) }}</td>
                    <td>
                        @if($req->user && $req->user->medicalProfile)
                            <a href="{{ route('driver.medical-info-view', $req->user->id) }}" class="btn btn-sm btn-info">
                                View
                            </a>
                        @else
                            <span class="text-muted">No info</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center">No patients assigned yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
