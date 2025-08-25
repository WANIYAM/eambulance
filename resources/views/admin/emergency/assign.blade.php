@extends('admin.layout')

@section('content')
<div class="container">
  <h2>Assign Driver</h2>
  <div class="mb-3">
    <strong>Pickup:</strong> {{ $request->pickup_address }} <br>
    <strong>Hospital:</strong> {{ $request->hospital_name }} <br>
    <strong>Type:</strong> {{ ucfirst($request->type) }}
  </div>

  <form method="POST" action="{{ route('admin.emergency.assign', $request->id) }}">
    @csrf
    <div class="mb-3">
      <label class="form-label">Select Driver</label>
      <select name="driver_id" class="form-select">
        @foreach($drivers as $d)
          <option value="{{ $d->id }}" @selected($request->driver_id == $d->id)>{{ $d->name }} ({{ $d->phone }})</option>
        @endforeach
      </select>
    </div>
    <button class="btn btn-primary">Assign</button>
    <a href="{{ route('admin.emergency.index') }}" class="btn btn-secondary ms-2">Back</a>
  </form>
</div>
@endsection
