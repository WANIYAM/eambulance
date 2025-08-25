@extends('admin.layout')

@section('content')
<div class="container">
    <h2>Manage Ambulances</h2>
    <a href="{{ route('admin.ambulances.create') }}" class="btn btn-primary mb-3">+ Add Ambulance</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Image</th>
                <th>Vehicle Number</th>
                <th>Type</th>
                <th>Equipment</th>
                <th>Cost</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($ambulances as $ambulance)
            <tr>
                <td>
                    @if($ambulance->image)
                        <img src="{{ asset('storage/'.$ambulance->image) }}" width="80">
                    @endif
                </td>
                <td>{{ $ambulance->vehicle_number }}</td>
                <td>{{ $ambulance->type }}</td>
                <td>{{ ucfirst($ambulance->equipment_level) }}</td>
                <td>Rs. {{ number_format($ambulance->cost,2) }}</td>
                <td>{{ ucfirst($ambulance->current_status) }}</td>
                <td>
                    <a href="{{ route('admin.ambulances.edit', $ambulance->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form action="{{ route('admin.ambulances.destroy', $ambulance->id) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger"
                            onclick="return confirm('Are you sure to delete this?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
