@extends('admin.layout')

@section('content')
<div class="container">
  <h2>Emergency Requests</h2>
  @if(session('success')) 
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <table class="table">
    <thead>
      <tr>
        <th>User/Guest</th>
        <th>Phone</th>
        <th>Pickup</th>
        <th>Hospital</th>
        <th>Type</th>
        <th>Status</th>
        <th>Driver</th>
        <th>Assign</th>
        <th>Update Status</th>
        <th>Delete</th> {{-- New column --}}
      </tr>
    </thead>
    <tbody>
    @foreach($requests as $req)
      <tr>
        <td>{{ $req->user->name ?? $req->name ?? 'Guest' }}</td>
        <td>{{ $req->phone }}</td>
        <td>{{ $req->pickup_address }}</td>
        <td>{{ $req->hospital_name }}</td>
        <td>{{ ucfirst($req->type) }}</td>
        <td>{{ ucfirst(str_replace('_',' ',$req->status)) }}</td>
        <td>{{ $req->driver->name ?? 'Not Assigned' }}</td>
        <td>
          <a href="{{ route('admin.emergency.assign.form', $req->id) }}" class="btn btn-primary btn-sm">Assign</a>
        </td>
        <td>
          <form method="POST" action="{{ route('admin.emergency.updateStatus', $req->id) }}">
            @csrf
            <select name="status" class="form-select form-select-sm d-inline-block w-auto">
              @foreach(['pending','assigned','in_progress','completed','cancelled'] as $s)
                <option value="{{ $s }}" @selected($req->status === $s)>{{ ucfirst(str_replace('_',' ',$s)) }}</option>
              @endforeach
            </select>
            <button class="btn btn-sm btn-secondary">Update</button>
          </form>
        </td>
        <td>
          <form method="POST" action="{{ route('admin.emergency.delete', $req->id) }}" onsubmit="return confirm('Are you sure you want to delete this request?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">Delete</button>
          </form>
        </td>
      </tr>
    @endforeach
    </tbody>
  </table>
</div>
@endsection
