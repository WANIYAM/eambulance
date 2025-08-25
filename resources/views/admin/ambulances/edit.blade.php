@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Edit Ambulance</h2>

    <form action="{{ route('ambulances.update', $ambulance->id) }}" method="POST" enctype="multipart/form-data">
        @csrf @method('PUT')

        <div class="mb-3">
            <label>Vehicle Number</label>
            <input type="text" name="vehicle_number" class="form-control" value="{{ $ambulance->vehicle_number }}" required>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" value="{{ $ambulance->type }}" required>
        </div>

        <div class="mb-3">
            <label>Equipment Level</label>
            <select name="equipment_level" class="form-control">
                <option value="basic" {{ $ambulance->equipment_level == 'basic' ? 'selected' : '' }}>Basic</option>
                <option value="advanced" {{ $ambulance->equipment_level == 'advanced' ? 'selected' : '' }}>Advanced</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Cost</label>
            <input type="number" name="cost" class="form-control" value="{{ $ambulance->cost }}" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="current_status" class="form-control">
                <option value="available" {{ $ambulance->current_status == 'available' ? 'selected' : '' }}>Available</option>
                <option value="busy" {{ $ambulance->current_status == 'busy' ? 'selected' : '' }}>Busy</option>
                <option value="maintenance" {{ $ambulance->current_status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Image</label>
            @if($ambulance->image)
                <img src="{{ asset('storage/'.$ambulance->image) }}" width="80" class="d-block mb-2">
            @endif
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Update Ambulance</button>
    </form>
</div>
@endsection
