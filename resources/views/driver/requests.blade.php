@extends('driver.layout')

@section('content')
<div class="container">
    <h2>My Emergency Requests</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>User/Guest</th>
                <th>Phone</th>
                <th>Pickup</th>
                <th>Hospital</th>
                <th>Type</th>
                <th>Status</th>
                <th>Medical Info</th>
            </tr>
        </thead>
        <tbody>
            @forelse($requests as $req)
                <tr>
                    <td>{{ $req->user->name ?? $req->name ?? 'Guest' }}</td>
                    <td>{{ $req->phone }}</td>
                    <td>{{ $req->pickup_address }}</td>
                    <td>{{ $req->hospital_name }}</td>
                    <td>{{ ucfirst($req->type) }}</td>
                    <td>{{ ucfirst(str_replace('_', ' ', $req->status)) }}</td>
                    <td>
                        <a href="{{ route('driver.requests.medical-info', $req->id) }}" class="btn btn-info btn-sm">
                            View Medical Info
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No requests assigned yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
