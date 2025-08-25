@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Add New Ambulance</h2>

    <form action="{{ route('ambulances.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label>Vehicle Number</label>
            <input type="text" name="vehicle_number" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Type</label>
            <input type="text" name="type" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Equipment Level</label>
            <select name="equipment_level" class="form-control" required>
                <option value="basic">Basic</option>
                <option value="advanced">Advanced</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Cost</label>
            <input type="number" name="cost" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>Status</label>
            <select name="current_status" class="form-control" required>
                <option value="available">Available</option>
                <option value="busy">Busy</option>
                <option value="maintenance">Maintenance</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">Save Ambulance</button>
    </form>
</div>
@endsection
