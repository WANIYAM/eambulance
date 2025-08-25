@extends('admin.layout')

@section('content')
<div class="container py-4">
    <h2>Edit Driver</h2>

    {{-- Show validation errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <form action="{{ route('admin.drivers.update', $driver->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $driver->name) }}" required>
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control" value="{{ old('phone', $driver->phone) }}" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $driver->email) }}" required>
                </div>

                <div class="mb-3">
                    <label for="certification" class="form-label">Certification</label>
                    <input type="text" name="certification" class="form-control" value="{{ old('certification', $driver->certification) }}">
                </div>

                <div class="mb-3">
                    <label for="ambulance_id" class="form-label">Assign Ambulance</label>
                    <select name="ambulance_id" class="form-select">
                        <option value="">-- Select Ambulance --</option>
                        @foreach($ambulances as $ambulance)
                            <option value="{{ $ambulance->id }}" 
                                {{ old('ambulance_id', $driver->ambulance_id) == $ambulance->id ? 'selected' : '' }}>
                                {{ $ambulance->vehicle_number }} ({{ ucfirst($ambulance->equipment_level) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="btn btn-success">Update Driver</button>
                <a href="{{ route('admin.drivers.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
