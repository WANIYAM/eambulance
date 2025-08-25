@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">
                {{ isset($driver) ? 'Edit Driver' : 'Add Driver' }}
            </h5>
        </div>
        <div class="card-body">
            <form action="{{ isset($driver) ? route('admin.drivers.update', $driver) : route('admin.drivers.store') }}" method="POST">
                @csrf
                @if(isset($driver))
                    @method('PUT')
                @endif

                <div class="form-group mb-3">
                    <label>Name</label>
                    <input type="text" name="name" value="{{ old('name', $driver->name ?? '') }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Phone</label>
                    <input type="text" name="phone" value="{{ old('phone', $driver->phone ?? '') }}" class="form-control" required>
                </div>

                <div class="form-group mb-3">
                    <label>Email</label>
                    <input type="email" name="email" value="{{ old('email', $driver->email ?? '') }}" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Certification</label>
                    <input type="text" name="certification" value="{{ old('certification', $driver->certification ?? '') }}" class="form-control">
                </div>

                <div class="form-group mb-3">
                    <label>Assign Ambulance</label>
                    <select name="ambulance_id" class="form-control">
                        <option value="">-- None --</option>
                        @foreach($ambulances as $ambulance)
                            <option value="{{ $ambulance->id }}"
                                {{ old('ambulance_id', $driver->ambulance_id ?? '') == $ambulance->id ? 'selected' : '' }}>
                                {{ $ambulance->vehicle_number }} ({{ ucfirst($ambulance->equipment_level) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary">
                        Back
                    </a>
                    <button type="submit" class="btn btn-primary">
                        {{ isset($driver) ? 'Update Driver' : 'Add Driver' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
