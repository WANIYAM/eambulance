@extends('layouts.app')

@section('content')
<div class="container">
  <h2>My Requests</h2>
  @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div>@endif
  <table class="table">
    <thead><tr>
      <th>Phone</th><th>Pickup</th><th>Hospital</th><th>Type</th><th>Status</th><th>Driver</th>
    </tr></thead>
    <tbody>
      @forelse($requests as $r)
        <tr>
          <td>{{ $r->phone }}</td>
          <td>{{ $r->pickup_address }}</td>
          <td>{{ $r->hospital_name }}</td>
          <td>{{ ucfirst($r->type) }}</td>
          <td>{{ ucfirst(str_replace('_',' ',$r->status)) }}</td>
          <td>{{ $r->driver->name ?? '—' }}</td>
        </tr>
      @empty
        <tr><td colspan="6" class="text-center">No requests yet.</td></tr>
      @endforelse
    </tbody>
  </table>
</div>
@endsection
